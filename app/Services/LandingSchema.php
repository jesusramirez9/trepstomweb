<?php

namespace App\Services;

/**
 * Datos estructurados (schema.org en JSON-LD) de la landing: la empresa, el sitio,
 * la página, los servicios con sus precios y las preguntas frecuentes.
 */
class LandingSchema
{
    /**
     * @param  array{
     *     seo: array{titulo: string, descripcion: string, imagen: string, logo: string, pais: string, idioma: string, redes: list<string>},
     *     contacto: array{email: string, whatsapp: string},
     *     servicios: list<array{nombre: string, descripcion: string}>,
     *     planes: list<array{nombre: string, descripcion: string, precio: string}>,
     *     faqs: list<array{pregunta: string, respuesta: string}>,
     *     mostrar_planes: bool
     * }  $landing
     * @return array<string, mixed>
     */
    public function build(array $landing, string $url): array
    {
        $seo = $landing['seo'];
        $home = rtrim($url, '/').'/';
        $organizationId = $home.'#organizacion';
        $websiteId = $home.'#sitio';

        $organization = array_filter([
            '@type' => 'ProfessionalService',
            '@id' => $organizationId,
            'name' => 'Trepstom',
            'url' => $home,
            'logo' => asset($seo['logo']),
            'image' => asset($seo['imagen']),
            'description' => $seo['descripcion'],
            'slogan' => 'Automatizamos lo que hoy te quita horas en tu negocio.',
            'email' => $landing['contacto']['email'],
            'telephone' => '+'.$landing['contacto']['whatsapp'],
            'areaServed' => ['@type' => 'Country', 'name' => 'Perú'],
            'address' => ['@type' => 'PostalAddress', 'addressCountry' => $seo['pais']],
            'knowsLanguage' => 'es',
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'contactType' => 'customer service',
                'email' => $landing['contacto']['email'],
                'telephone' => '+'.$landing['contacto']['whatsapp'],
                'areaServed' => $seo['pais'],
                'availableLanguage' => 'Spanish',
            ],
            'sameAs' => $seo['redes'],
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name' => 'Servicios de Trepstom',
                'itemListElement' => $this->offers($landing),
            ],
        ], fn (mixed $value): bool => $value !== []);

        $graph = [
            $organization,
            [
                '@type' => 'WebSite',
                '@id' => $websiteId,
                'url' => $home,
                'name' => 'Trepstom',
                'inLanguage' => $seo['idioma'],
                'publisher' => ['@id' => $organizationId],
            ],
            [
                '@type' => 'WebPage',
                '@id' => $home.'#pagina',
                'url' => $home,
                'name' => $seo['titulo'],
                'description' => $seo['descripcion'],
                'inLanguage' => $seo['idioma'],
                'isPartOf' => ['@id' => $websiteId],
                'about' => ['@id' => $organizationId],
                'primaryImageOfPage' => ['@type' => 'ImageObject', 'url' => asset($seo['imagen']), 'width' => 1200, 'height' => 630],
            ],
        ];

        if ($landing['faqs'] !== []) {
            $graph[] = [
                '@type' => 'FAQPage',
                '@id' => $home.'#faq',
                'mainEntity' => array_map(fn (array $faq): array => [
                    '@type' => 'Question',
                    'name' => $faq['pregunta'],
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['respuesta']],
                ], $landing['faqs']),
            ];
        }

        return ['@context' => 'https://schema.org', '@graph' => $graph];
    }

    /**
     * Los servicios por rubro y, si la landing los muestra, los planes con su precio.
     *
     * @param  array{
     *     servicios: list<array{nombre: string, descripcion: string}>,
     *     planes: list<array{nombre: string, descripcion: string, precio: string}>,
     *     mostrar_planes: bool
     * }  $landing
     * @return list<array<string, mixed>>
     */
    private function offers(array $landing): array
    {
        $offers = array_map(fn (array $servicio): array => [
            '@type' => 'Offer',
            'itemOffered' => [
                '@type' => 'Service',
                'name' => 'Software para '.mb_strtolower($servicio['nombre']),
                'description' => $servicio['descripcion'],
            ],
        ], $landing['servicios']);

        if (! $landing['mostrar_planes']) {
            return $offers;
        }

        foreach ($landing['planes'] as $plan) {
            $offers[] = [
                '@type' => 'Offer',
                'price' => self::price($plan['precio']),
                'priceCurrency' => 'PEN',
                'itemOffered' => [
                    '@type' => 'Service',
                    'name' => $plan['nombre'],
                    'description' => $plan['descripcion'],
                ],
            ];
        }

        return $offers;
    }

    /**
     * "S/ 1,200" → "1200".
     */
    public static function price(string $label): string
    {
        return preg_replace('/[^0-9.]/', '', str_replace(',', '', $label)) ?? '';
    }
}
