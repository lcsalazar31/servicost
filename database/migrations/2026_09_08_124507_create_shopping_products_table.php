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
        Schema::create('shopping_products', function (Blueprint $table) {
            $table->id();
            $table->integer('idShopping');
            $table->integer('idProduct');
            $table->decimal('total', 12, 2);
            $table->integer('count');
            $table->integer('isVisible')->default(1);
            $table->integer('user_id_visible')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shopping_products');
    }
};
