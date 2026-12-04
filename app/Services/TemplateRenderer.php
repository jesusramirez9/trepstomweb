<?php

namespace App\Services;

use App\Models\MessageTemplate;

/**
 * Reemplaza las variables {nombre}, {negocio}… de las plantillas de mensajes.
 * Las variables desconocidas o sin valor se dejan intactas.
 */
class TemplateRenderer
{
    /**
     * @param  array<string, string|int|float|null>  $variables
     */
    public function render(string $body, array $variables): string
    {
        return (string) preg_replace_callback(
            '/\{(\w+)\}/u',
            fn (array $match): string => isset($variables[$match[1]]) ? (string) $variables[$match[1]] : $match[0],
            $body,
        );
    }

    /**
     * @param  array<string, string|int|float|null>  $variables
     */
    public function renderTemplate(string $key, array $variables): string
    {
        $body = MessageTemplate::query()->where('key', $key)->value('body');

        return $this->render(is_string($body) ? $body : '', $variables);
    }
}
