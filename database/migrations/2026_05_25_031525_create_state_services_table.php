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
        Schema::create('state_services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('color')->default('ffffff'); // color de fondo
            $table->string('text_color')->default('000000'); // color de texto
            $table->text('comment')->nullable();
            $table->integer('state')->default(1);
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
        Schema::dropIfExists('state_services');
    }
};
