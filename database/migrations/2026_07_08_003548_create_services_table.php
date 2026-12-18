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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->integer('authorization');
            $table->integer('visit')->default(0);
            $table->integer('idType');
            $table->integer('idClass');
            $table->integer('idState');
            $table->date('date');
            $table->integer('idInsured');
            $table->time('time');
            $table->integer('idService');
            $table->decimal('price', 12, 2);
            $table->integer('idResource_tec');
            $table->decimal('price_tec', 12, 2);
            $table->integer('idResource_veh');
            $table->decimal('price_veh', 12, 2);
            //$table->boolean('payReourceVeh');
            $table->integer('nDocument')->nullable();
            $table->date('dateClose')->nullable();
            $table->integer('nAnexo')->nullable();
            $table->integer('idInvoice')->nullable();
            $table->text('comment')->nullable();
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
        Schema::dropIfExists('services');
    }
};
