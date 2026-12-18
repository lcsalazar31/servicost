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
        Schema::create('invoice_management', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->integer('idTypeInvoice');
            $table->string('invoice');
            $table->integer('idState');
            $table->integer('idClient');
            $table->decimal('subtotal', 12, 2);
            $table->date('datePay')->nullable();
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
        Schema::dropIfExists('invoice_management');
    }
};
