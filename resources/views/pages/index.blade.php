<?php

declare(strict_types=1);

use function Laravel\Folio\name;

// Come per login e register: la pagina del tema sostituisce quella del modulo e ne riprende il nome di rotta.
name('home');

?>

{{-- La home e' una sola: `/{lingua}` e `/{lingua}/home` mostrano lo stesso contenuto, con lo stesso canonical. --}}
@include('pub_theme::pages.home')
