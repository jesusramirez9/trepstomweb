<?php

namespace App\Http\Controllers;

use App\Services\LandingSchema;
use Illuminate\Contracts\View\View;

class LandingController extends Controller
{
    /**
     * Muestra la landing page con los contenidos definidos en config/landing.php.
     */
    public function __invoke(): View
    {
        $landing = config('landing');
        $mostrarPlanes = (bool) $landing['mostrar_planes'];
        $contacto = $landing['contacto'];

        return view('landing', [
            'seo' => $landing['seo'],
            'schema' => app(LandingSchema::class)->build($landing, route('home')),
            'mostrarPlanes' => $mostrarPlanes,
            'enlaces' => $this->enlacesDeNavegacion($mostrarPlanes),
            'servicios' => $landing['servicios'],
            'slides' => $landing['slides'],
            'consultoria' => $landing['consultoria'],
            'hosting' => $landing['hosting'],
            'pasos' => $landing['pasos'],
            'beneficios' => $landing['beneficios'],
            'imagenBeneficios' => $landing['imagen_beneficios'] ? asset($landing['imagen_beneficios']) : null,
            'planes' => $landing['planes'],
            'faqs' => $landing['faqs'],
            'email' => $contacto['email'],
            'whatsappVisible' => $contacto['whatsapp_visible'],
            'whatsappUrl' => 'https://wa.me/'.$contacto['whatsapp'],
            'whatsappUrlConMensaje' => 'https://wa.me/'.$contacto['whatsapp'].'?text='.rawurlencode($contacto['whatsapp_mensaje']),
            'anio' => now()->year,
        ]);
    }

    /**
     * Enlaces del menú principal (href => etiqueta).
     *
     * @return array<string, string>
     */
    private function enlacesDeNavegacion(bool $mostrarPlanes): array
    {
        return array_filter([
            '#servicios' => 'Servicios',
            '#como-funciona' => 'Cómo funciona',
            '#beneficios' => 'Beneficios',
            '#calculadora' => 'Calcula tu ahorro',
            '#planes' => $mostrarPlanes ? 'Planes' : null,
            '#faq' => 'Preguntas',
        ]);
    }
}
