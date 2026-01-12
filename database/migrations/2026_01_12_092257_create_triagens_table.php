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
        Schema::create('triagens', function (Blueprint $table) {
    $table->id();
    $table->foreignId('paciente_id')->constrained()->onDelete('cascade');
    $table->string('classificacao_risco');
    $table->text('queixa_principal')->nullable();
    $table->string('estado_sync')->default('sincronizado');
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('triagens');
    }
};
