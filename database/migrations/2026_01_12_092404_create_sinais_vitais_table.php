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
        Schema::create('sinais_vitais', function (Blueprint $table) {
    $table->id();
    $table->foreignId('triagen_id')->constrained()->onDelete('cascade');
    $table->float('temperatura')->nullable();
    $table->string('pressao_arterial')->nullable();
    $table->integer('frequencia_cardiaca')->nullable();
    $table->integer('saturacao_oxigenio')->nullable();
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sinais_vitais');
    }
};
