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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->string('domain');
            $table->string('type', 30);
            $table->date('expires_on')->index();
            $table->decimal('annual_amount', 10, 2);
            $table->string('cpanel_url')->nullable();
            $table->string('cpanel_user')->nullable();
            $table->text('cpanel_password')->nullable();
            $table->string('webmail_url')->nullable();
            $table->string('mail_user')->nullable();
            $table->text('mail_password')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
