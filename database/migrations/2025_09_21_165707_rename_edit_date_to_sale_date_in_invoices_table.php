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
        Schema::table('invoices', function (Blueprint $table) {
            $table->renameColumn('edit_date', 'sale_date');
        });

        // Aktualizuj komentarz kolumny
        Schema::table('invoices', function (Blueprint $table) {
            $table->date('sale_date')->comment('Data sprzedaży')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->renameColumn('sale_date', 'edit_date');
        });

        // Przywróć oryginalny komentarz
        Schema::table('invoices', function (Blueprint $table) {
            $table->date('edit_date')->comment('Data ostatniej edycji')->change();
        });
    }
};
