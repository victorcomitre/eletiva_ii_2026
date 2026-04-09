<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * MIGRATION: Cria a tabela 'categories'
 *
 * Categorias classificam os veículos da frota (ex: Econômico, SUV, Luxo).
 * É uma tabela simples que serve como "pai" na relação 1:N com vehicles.
 *
 * Relacionamento:
 * - Uma categoria TEM MUITOS veículos (1:N)
 * - categories.id → vehicles.category_id
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            // id() cria uma coluna bigint, unsigned, auto_increment, primary key
            $table->id();

            // unique() → não pode existir duas categorias com o mesmo nome
            $table->string('name', 100)->unique();

            // text() → campo de texto longo, sem limite fixo de caracteres
            $table->text('description')->nullable();

            // timestamps() cria duas colunas: created_at e updated_at
            // O Laravel preenche automaticamente via Eloquent
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
