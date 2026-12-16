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

    /*aqui colocamos la estructura personalizada de la tabla users de laravel */
        Schema::table('users', function (Blueprint $table) {
            $table->string('last_name', 150)->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('address')->nullable();
            $table->string('role', 20)->default('customer');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        /*si necesitamos revertir los cambios down lo permite  */
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'last_name',
                'phone',
                'address',
                'role'
            ]);
        });
    }
};
