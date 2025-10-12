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
        Schema::create('carrito_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->uuid('sesion_id')->nullable()->index();
            $table->unsignedBigInteger('id_producto'); // solo referencia
            $table->integer('cantidad')->default(1);
            $table->timestamps();

            $table->unique(['usuario_id', 'id_producto']); // evita duplicados
            $table->unique(['sesion_id', 'id_producto']);  // evita duplicados
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carrito_items');
    }
};
