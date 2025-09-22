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
        Schema::create('offerts', function (Blueprint $table) {
            $table->id();
    $table->foreignId('product_id')->constrained()->cascadeOnDelete();
    
    $table->string('name');
    $table->text('description')->nullable();

    // Tipo de descuento: porcentaje o monto fijo
    $table->enum('discount_type', ['percent', 'fixed'])->default('percent');
    $table->decimal('discount_value', 10, 2);

    $table->dateTime('starts_at')->nullable();
    $table->dateTime('ends_at')->nullable();

    $table->unsignedInteger('usage_limit')->nullable(); 
    $table->unsignedInteger('times_used')->default(0);

    $table->boolean('is_active')->default(true);
    $table->json('meta')->nullable();

    $table->timestamps();

    // índices
    $table->index('product_id');
    $table->index(['starts_at', 'ends_at']);
    $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offerts');
    }
};
