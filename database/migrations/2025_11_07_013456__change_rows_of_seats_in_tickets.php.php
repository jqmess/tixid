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
        Schema::table(table: 'tickets', callback:function (Blueprint $table): void {
            $table->json(column: 'rows_of_seats')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
       
        Schema::table(table: 'tickets', callback:function (Blueprint $table): void {
            $table->seting(column: 'rows_of_seats')->change();
        });
    }
};
