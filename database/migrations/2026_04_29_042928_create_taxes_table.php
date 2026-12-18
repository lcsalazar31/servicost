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
        Schema::create('taxes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('percentage');
            $table->integer('typeTaxes')->comment('1-Servicio / 2-Factura / 3-Adicional / 4-Compra');
            $table->integer('idType');
            $table->text('comment')->nullable();
            $table->integer('state')->default(1);
            $table->integer('isVisible')->default(1);
            $table->integer('user_id_visible');
            $table->integer('utility')->default(0);
            $table->integer('autoTetencion')->default(0);
            $table->integer('retencion')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('taxes');
    }
};
