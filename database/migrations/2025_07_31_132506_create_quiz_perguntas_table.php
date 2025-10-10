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
       Schema::create('quiz_perguntas', function (Blueprint $table) {
        $table->id();
        $table->foreignId('licao_id')->constrained()->onDelete('cascade');
        $table->enum('tipo', ['multipla', 'dissertativa'])->default('multipla');
        $table->text('pergunta');
        $table->json('opcoes')->nullable(); // somente para múltipla
        $table->text('resposta_correta')->nullable(); // para múltipla
        $table->text('resposta_modelo')->nullable(); // para dissertativa
        $table->timestamps();
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quiz_perguntas');
    }
};
