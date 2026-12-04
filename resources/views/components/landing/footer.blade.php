@props(['anio'])

<footer class="bg-ink px-[18px] pt-12 pb-[120px] text-footer-text md:px-6">
    <div class="mx-auto flex max-w-[1200px] flex-col items-start gap-6 md:flex-row md:flex-wrap md:items-center md:justify-between">
        <img src="{{ asset('images/trepstom-horizontal.svg') }}" alt="Trepstom" width="130" height="28" loading="lazy" class="h-7 w-auto brightness-0 invert">
        <nav class="flex flex-wrap gap-x-6 gap-y-3 text-sm" aria-label="Enlaces del pie de página">
            <a href="#servicios" class="text-footer-text hover:text-white">Servicios</a>
            <a href="#como-funciona" class="text-footer-text hover:text-white">Cómo funciona</a>
            <a href="#contacto" class="text-footer-text hover:text-white">Contacto</a>
        </nav>
        <span class="text-sm">© {{ $anio }} Trepstom</span>
    </div>
</footer>
