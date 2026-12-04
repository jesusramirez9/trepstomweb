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
        Schema::create('proposals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->string('number', 20)->unique();
            $table->string('plan_key', 20);
            $table->string('plan_name');
            $table->decimal('plan_price', 10, 2);
            $table->json('plan_items');
            $table->decimal('discount_percent', 5, 2)->default(0);
            $table->unsignedSmallInteger('validity_days')->default(15);
            $table->boolean('include_hosting')->default(true);
            $table->decimal('hosting_amount', 10, 2)->nullable();
            $table->text('notes')->nullable();
            $table->string('status', 20)->default('borrador')->index();
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('accepted_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proposals');
    }
};
