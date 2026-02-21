<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('skates', function (Blueprint $table) {
            $table->id();
            $table->string('model');
            $table->string('brand');
            $table->json('sizes'); // доступные размеры
            $table->integer('quantity');
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('skates');
    }
};