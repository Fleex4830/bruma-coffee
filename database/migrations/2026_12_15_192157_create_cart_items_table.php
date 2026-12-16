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
          Schema::create('cart_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                /*esto permite que si eliminamos un usuario su carrito tambien se elimina */
                ->cascadeOnDelete();

            $table->foreignId('product_id')
                ->constrained()
                /*esto no permite que elminemos productos que esten en un carrito actual */
                ->restrictOnDelete();

            $table->unsignedInteger('quantity');
            /*esto hace que para un mismo usuario no se repita un producto en el carrito  */
            $table->unique(['user_id', 'product_id']);

            // Timestamps
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};
