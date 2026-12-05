<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Descripción del plan para el documento de propuesta, con los textos iniciales del diseño.
     */
    public function up(): void
    {
        Schema::table('catalog_plans', function (Blueprint $table) {
            $table->text('description')->nullable()->after('name');
        });

        $descriptions = [
            'web' => 'Una web profesional para que sus clientes lo encuentren, conozcan sus servicios y le escriban directamente por WhatsApp.',
            'gestion' => 'Un sistema a la medida para ordenar clientes, pedidos y cobros, con recordatorios automáticos y reportes para tomar decisiones.',
            'tienda' => 'Una tienda en línea propia para vender las 24 horas, con pagos seguros e inventario sincronizado.',
        ];

        foreach ($descriptions as $key => $description) {
            DB::table('catalog_plans')->where('key', $key)->update(['description' => $description]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('catalog_plans', function (Blueprint $table) {
            $table->dropColumn('description');
        });
    }
};
