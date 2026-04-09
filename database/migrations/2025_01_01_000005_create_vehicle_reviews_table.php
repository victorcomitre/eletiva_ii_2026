<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * MIGRATION: Cria a tabela 'vehicle_reviews'
 *
 * Tabela EXTRA que enriquece o projeto — permite que clientes avaliem
 * os veículos que já alugaram. Isso demonstra mais um relacionamento
 * N:1 no banco e agrega valor ao sistema.
 *
 * Relacionamentos:
 * - Uma avaliação PERTENCE A um usuário (N:1)
 * - Uma avaliação PERTENCE A um veículo (N:1)
 *
 * Regra sugerida: só permitir avaliação se o cliente tiver uma reserva
 * com status 'completed' para aquele veículo (validado no Controller).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicle_reviews', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('vehicle_id')->constrained()->onDelete('cascade');

            // Nota de 1 a 5 estrelas (validado no Form Request)
            $table->tinyInteger('rating');

            // Comentário opcional do cliente
            $table->text('comment')->nullable();

            $table->timestamps();

            // ÍNDICE ÚNICO: um cliente só pode avaliar um veículo uma vez
            // Se tentar inserir duplicata, o banco rejeita automaticamente
            $table->unique(['user_id', 'vehicle_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicle_reviews');
    }
};
