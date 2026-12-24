/**
 * Verifica del front office in un browser reale (#1298): stato HTTP, axe WCAG 2.2 AA, scorrimento orizzontale, CLS, LCP,
 * errori JavaScript, risorse mancanti, richieste a terzi, chiavi di traduzione non risolte. Esce con 1 se trova un problema.
 *
 * Solo su ambienti con dati sintetici. Da `laravel/`:
 *   FO_BASE_URL=https://staging.example FO_EMAIL=… FO_PASSWORD=… node Themes/Zero/tests/browser/front-office-audit.mjs
 *
 * FO_EMAIL/FO_PASSWORD   utente sintetico verificato; senza, si controllano solo le pagine da ospite
 * FO_OUT                 cartella per schermate e report.json; senza, nessun file viene scritto
 * FO_HOST_RULES          regole di Chromium per gli host locali, es. "MAP quaeris.local 127.0.0.1"
 * PUPPETEER_EXECUTABLE_PATH  browser gia' installato
 */
import { mkdirSync, readFileSync, writeFileSync } from 'node:fs';
import { createRequire } from 'node:module';
import puppeteer from 'puppeteer';

const base = process.env.FO_BASE_URL?.replace(/\/$/, '');
if (!base) {
    console.error('Manca FO_BASE_URL (solo ambienti con dati sintetici).');
    process.exit(2);
}

const { FO_EMAIL: email, FO_PASSWORD: password, FO_OUT: out, FO_HOST_RULES: hostRules } = process.env;
const axe = readFileSync(createRequire(import.meta.url).resolve('axe-core/axe.min.js'), 'utf8');
const widths = [320, 768, 1440];
const axeTags = ['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa', 'best-practice'];
const maxCls = 0.1;
const maxLcp = 2500;

// [percorso, stato atteso]
const guestPages = [
    ['/it', 200],
    ['/en/home', 200],
    ['/it/auth/login', 200],
    ['/it/auth/password/reset', 200],
    ['/it/auth/password/token-di-prova', 200],
    ['/it/cookie-policy', 200],
    ['/it/pagina-inesistente', 404],
];
const userPages = [
    ['/it/home', 200],
    ['/it/dashboard', 200],
    ['/it/profile/edit', 200],
    ['/it/area-personale/pratiche', 200],
    ['/it/area-personale/servizi', 200],
    ['/it/area-personale/impostazioni', 200],
    ['/it/notifications', 200],
    ['/it/auth/password/confirm', 200],
];

const observeVitals = () => {
    window.foVitals = { cls: 0, lcp: 0 };
    new PerformanceObserver((list) => list.getEntries().forEach((entry) => {
        if (!entry.hadRecentInput) window.foVitals.cls += entry.value;
    })).observe({ type: 'layout-shift', buffered: true });
    new PerformanceObserver((list) => list.getEntries().forEach((entry) => {
        window.foVitals.lcp = entry.startTime;
    })).observe({ type: 'largest-contentful-paint', buffered: true });
};

const inspect = async (tags) => {
    const { violations } = await window.axe.run(document, { runOnly: tags });

    return {
        path: location.pathname,
        lang: document.documentElement.lang,
        title: document.title,
        overflow: document.documentElement.scrollWidth > window.innerWidth,
        rawKeys: document.body.innerText.match(/\b[a-z_]+::[a-z_.]+/g) ?? [],
        violations: violations.map((v) => `${v.id} (${v.impact}, ${v.nodes.length}): ${v.nodes[0].target.join(' ')}`),
        ...window.foVitals,
    };
};

async function audit(context, who, [path, expected], width) {
    const page = await context.newPage();
    const problems = [];
    await page.setViewport({ width, height: 900 });
    await page.evaluateOnNewDocument(observeVitals);
    page.on('pageerror', (error) => problems.push(`errore JavaScript: ${error.message}`));
    page.on('response', (response) => {
        const isDocument = response.request().isNavigationRequest();
        if (!isDocument && response.status() >= 400) problems.push(`${response.status()} ${response.url()}`);
    });
    page.on('request', (request) => {
        const url = new URL(request.url());
        if (url.protocol.startsWith('http') && url.host !== new URL(base).host) problems.push(`richiesta a terzi: ${url.host}`);
    });

    let measured = {};
    try {
        const response = await page.goto(base + path, { waitUntil: 'load', timeout: 30000 });
        await new Promise((resolve) => setTimeout(resolve, 300));
        await page.evaluate(axe);
        measured = await page.evaluate(inspect, axeTags);
        if (response.status() !== expected) problems.push(`stato ${response.status()}, atteso ${expected}`);
        if (expected === 200 && measured.path !== path) problems.push(`rimandata a ${measured.path}`);
        if (!measured.lang) problems.push('manca la lingua del documento');
        if (!measured.title) problems.push('manca il titolo');
        if (measured.overflow) problems.push('scorrimento orizzontale');
        if (measured.cls > maxCls) problems.push(`CLS ${measured.cls.toFixed(3)}`);
        if (measured.lcp > maxLcp) problems.push(`LCP ${Math.round(measured.lcp)} ms`);
        problems.push(...measured.rawKeys.map((key) => `chiave non tradotta: ${key}`), ...measured.violations.map((v) => `axe ${v}`));
        if (out) await page.screenshot({ path: `${out}/${who}${path.replace(/[^a-z0-9]+/gi, '-')}-${width}.png`, fullPage: true });
    } catch (error) {
        problems.push(`pagina non verificata: ${error.message}`);
    }
    await page.close();

    return { who, path, width, cls: measured.cls, lcp: measured.lcp, problems: [...new Set(problems)] };
}

async function login(context) {
    const page = await context.newPage();
    await page.goto(`${base}/it/auth/login`, { waitUntil: 'load' });
    await page.type('input[type=email]', email);
    await page.type('input[type=password]', password);
    await page.keyboard.press('Enter');
    await page.waitForFunction(() => !location.pathname.endsWith('/auth/login'), { timeout: 15000 });
    await page.close();
}

const browser = await puppeteer.launch({ args: ['--no-sandbox', ...(hostRules ? [`--host-resolver-rules=${hostRules}`] : [])] });
const results = [];
try {
    if (out) mkdirSync(out, { recursive: true });
    for (const [who, pages] of [['ospite', guestPages], ['utente', userPages]]) {
        if (who === 'utente' && !(email && password)) {
            console.log('Pagine personali NON verificate: mancano FO_EMAIL e FO_PASSWORD.');
            continue;
        }
        const context = await browser.createBrowserContext();
        try {
            if (who === 'utente') await login(context);
        } catch (error) {
            results.push({ who, path: '/it/auth/login', width: null, problems: [`accesso non riuscito: ${error.message}`] });
            continue;
        }
        for (const page of pages) {
            // Una pagina per volta: in parallelo le schede in secondo piano falsano CLS e LCP.
            for (const width of widths) results.push(await audit(context, who, page, width));
        }
        await context.close();
    }
} finally {
    await browser.close();
}

if (out) writeFileSync(`${out}/report.json`, JSON.stringify(results, null, 2));
const failed = results.filter(({ problems }) => problems.length > 0);
for (const { who, path, width, problems } of failed) {
    console.log(`${who} ${path} @${width ?? 'accesso'}`);
    problems.forEach((problem) => console.log(`  - ${problem}`));
}
console.log(`${results.length} viste, ${failed.length} con problemi.`);
process.exit(failed.length > 0 ? 1 : 0);
