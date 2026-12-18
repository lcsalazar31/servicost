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
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->integer('identi')->nullable();
            $table->text('name');
            $table->text('email')->nullable();
            $table->text('adreess')->nullable();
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
        Schema::dropIfExists('clients');
    }
};
