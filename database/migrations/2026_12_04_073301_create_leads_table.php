<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('origen', 20)->index();
            $table->string('nombre')->nullable();
            $table->string('empresa')->nullable();
            $table->string('email');
            $table->string('telefono', 50)->nullable();
            $table->string('rubro', 50)->nullable();
            $table->text('mensaje')->nullable();
            $table->string('plan', 50)->nullable();
            $table->json('meta')->nullable();
            $table->string('ip', 45)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
