<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Для MySQL можно сделать поле hours nullable
        Schema::table('bookings', function (Blueprint $table) {
            $table->integer('hours')->nullable()->change();
        });
        
        // Или если хотите сохранить структуру, но с дефолтным значением:
        // $table->integer('hours')->default(0)->change();
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->integer('hours')->nullable(false)->change();
        });
    }
};