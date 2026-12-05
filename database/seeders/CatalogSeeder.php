<?php

namespace Database\Seeders;

use App\Models\CatalogExtra;
use App\Models\CatalogPlan;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    /**
     * Planes, adicionales y precio de renovación del prototipo.
     */
    public function run(): void
    {
        $plans = [
            'web' => ['Presencia web', 500, 'Una web profesional para que sus clientes lo encuentren, conozcan sus servicios y le escriban directamente por WhatsApp.', ['Web o landing page a medida', 'Formulario y botón de WhatsApp', 'Diseño adaptado a celulares', 'Configuración de dominio y hosting']],
            'gestion' => ['Sistema de gestión', 1200, 'Un sistema a la medida para ordenar clientes, pedidos y cobros, con recordatorios automáticos y reportes para tomar decisiones.', ['Clientes, citas o membresías', 'Cobros y recordatorios automáticos', 'Inventario y reportes', 'Capacitación a tu equipo']],
            'tienda' => ['Tienda en línea', 2300, 'Una tienda en línea propia para vender las 24 horas, con pagos seguros e inventario sincronizado.', ['Catálogo y carrito de compras', 'Pasarela de pagos', 'Inventario sincronizado', 'Notificaciones de pedido y envío']],
        ];

        foreach ($plans as $key => [$name, $price, $description, $items]) {
            CatalogPlan::query()->updateOrCreate(['key' => $key], ['name' => $name, 'description' => $description, 'price' => $price, 'items' => $items]);
        }

        $extras = [
            ['Catálogo de productos con fotos', 250],
            ['Reservas en línea', 400],
            ['Migración de datos desde Excel', 200],
            ['Capacitación adicional (2 h)', 100],
        ];

        foreach ($extras as $sort => [$name, $price]) {
            CatalogExtra::query()->updateOrCreate(['name' => $name], ['price' => $price, 'sort' => $sort]);
        }

        if (Setting::read(Setting::HOSTING_DEFAULT_PRICE) === null) {
            Setting::write(Setting::HOSTING_DEFAULT_PRICE, '300');
        }
    }
}
