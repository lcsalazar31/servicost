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
        Schema::create('shopping_attaches', function (Blueprint $table) {
            $table->id();
            $table->integer('idShopping');
            $table->string('name');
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
        Schema::dropIfExists('shopping_attaches');
    }
};
