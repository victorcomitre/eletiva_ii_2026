<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * MIGRATION: Cria a tabela 'vehicles'
 *
 * Esta é a tabela central do sistema — armazena toda a frota da locadora.
 * Cada veículo pertence a UMA categoria (relação N:1 com categories).
 *
 * Campos de destaque:
 * - daily_price: valor da diária em reais (decimal para precisão monetária)
 * - image: caminho da foto no storage do Laravel (não a foto em si)
 * - is_available: flag que o admin pode usar para tirar um carro do catálogo
 *   sem precisar excluí-lo (ex: carro em manutenção)
 *
 * Relacionamentos:
 * - Um veículo PERTENCE A uma categoria (N:1)
 * - Um veículo TEM MUITAS reservas (1:N)
 * - Um veículo TEM MUITAS avaliações (1:N)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();

            // foreignId() cria uma coluna bigint unsigned que referencia outra tabela
            // constrained() adiciona automaticamente a FK → categories.id
            // onDelete('restrict') → impede excluir categoria que tem veículos
            $table->foreignId('category_id')->constrained()->onDelete('restrict');

            $table->string('brand', 100);    // Marca: Toyota, Fiat, VW...
            $table->string('model', 100);    // Modelo: Corolla, Mobi, Polo...
            $table->year('year');             // Ano do veículo
            $table->string('plate', 10)->unique(); // Placa (única por veículo)
            $table->string('color', 50);

            // decimal(8,2) → até 999.999,99 — mais que suficiente para diárias
            $table->decimal('daily_price', 8, 2);

            // Caminho relativo da imagem no storage (ex: vehicles/corolla.jpg)
            $table->string('image', 255)->nullable();

            $table->tinyInteger('doors')->default(4);
            $table->tinyInteger('seats')->default(5);

            $table->enum('transmission', ['manual', 'automatic']);
            $table->boolean('air_conditioning')->default(true);
            $table->enum('fuel_type', ['gasoline', 'ethanol', 'flex', 'diesel', 'electric']);

            // Flag de disponibilidade — controlada pelo admin
            $table->boolean('is_available')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
