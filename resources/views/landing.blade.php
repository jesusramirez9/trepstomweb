<x-layouts::landing :title="$seo['titulo']" :description="$seo['descripcion']" :image="asset($seo['imagen'])" :schema="$schema">
    <x-landing.header :enlaces="$enlaces" />

    <main>
        <x-landing.hero :slides="$slides" :servicios="$servicios" />
        <x-landing.servicios :servicios="$servicios" :consultoria="$consultoria" :hosting="$hosting" />
        <x-landing.como-funciona :pasos="$pasos" />
        <x-landing.beneficios :beneficios="$beneficios" :imagen="$imagenBeneficios" />
        <livewire:landing.calculadora-ahorro />

        @if ($mostrarPlanes)
            <x-landing.planes :planes="$planes" />
        @endif

        <x-landing.faq :faqs="$faqs" />
        <x-landing.contacto :email="$email" :whatsapp-url="$whatsappUrl" :whatsapp-visible="$whatsappVisible" />
    </main>

    <x-landing.footer :anio="$anio" />
    <x-landing.cta-fijo :whatsapp-url="$whatsappUrlConMensaje" />
</x-layouts::landing>
