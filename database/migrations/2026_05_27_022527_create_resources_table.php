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
        Schema::create('resources', function (Blueprint $table) {
            $table->id();
            $table->integer('identi');
            $table->text('firstname');
            $table->text('lastname');
            $table->text('phone')->nullable();
            $table->text('email')->nullable();
            $table->text('isTecnical')->nullable();
            $table->text('isTransport')->nullable();
            $table->text('isAdministrative')->nullable();
            $table->integer('state')->default(1);
            $table->integer('isVisible')->default(1);
            $table->integer('user_id_visible');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resources');
    }
};
