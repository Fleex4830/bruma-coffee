<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            /*de esta forma se cre la estrucutra
            para colocar claves foraneas y constrained es q
            quien conecta la forma de categories.id con contegory_id */
            $table->foreignId('category_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('brand_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('region_id')
                ->nullable()
                ->constrained()
                /*si se elimna una region todos sus productos pasan a aser de region nula */
                ->nullOnDelete();

            $table->string('name', 150);
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2);
            $table->unsignedInteger('stock');
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);

            $table->string('presentation', 50)->nullable();
            $table->string('roast_type', 50)->nullable();
            $table->string('intensity', 50)->nullable();
            $table->string('caffeine_type', 50)->nullable();
            $table->unsignedInteger('weight')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
