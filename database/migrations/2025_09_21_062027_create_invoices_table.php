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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique()->comment('Nr faktury (np. F/4)');
            $table->string('buyer_nip', 10)->comment('NIP kupującego (10 cyfr)');
            $table->string('seller_nip', 10)->default('7582058098')->comment('NIP sprzedającego');
            $table->string('product_name')->comment('Nazwa produktu (np. SKP, FEX)');
            $table->decimal('net_amount', 10, 2)->comment('Kwota netto');
            $table->date('issue_date')->comment('Data wystawienia');
            $table->date('edit_date')->comment('Data ostatniej edycji');
            $table->timestamps();

            $table->index(['buyer_nip']);
            $table->index(['seller_nip']);
            $table->index(['issue_date']);
            $table->index(['invoice_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
