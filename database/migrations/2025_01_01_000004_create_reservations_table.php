<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * MIGRATION: Cria a tabela 'reservations'
 *
 * Esta é a tabela PIVÔ do sistema — ela CONECTA um usuário a um veículo
 * através de uma reserva com datas específicas.
 *
 * Aqui mora a lógica de negócio principal:
 * - pickup_date / return_date: período da reserva
 * - total_days: calculado no backend (return_date - pickup_date)
 * - total_price: calculado no backend (total_days × daily_price do veículo)
 * - status: ciclo de vida da reserva (pending → confirmed → active → completed)
 *
 * Relacionamentos:
 * - Uma reserva PERTENCE A um usuário (N:1)
 * - Uma reserva PERTENCE A um veículo (N:1)
 *
 * Regra crítica:
 * Não pode existir duas reservas para o MESMO veículo com datas que se
 * sobreponham (validado no Controller/Form Request, não no banco).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();

            // FK para o cliente que fez a reserva
            // cascade → se o usuário for excluído, suas reservas também são
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // FK para o veículo reservado
            // restrict → não permite excluir veículo que tem reservas
            $table->foreignId('vehicle_id')->constrained()->onDelete('restrict');

            $table->date('pickup_date');  // Data de retirada
            $table->date('return_date');  // Data de devolução

            // Campos calculados automaticamente pelo Controller
            $table->integer('total_days');
            $table->decimal('total_price', 10, 2); // até 99.999.999,99

            // Ciclo de vida da reserva:
            // pending    → cliente acabou de criar, aguardando confirmação do admin
            // confirmed  → admin confirmou, aguardando retirada
            // active     → cliente retirou o carro, reserva em andamento
            // completed  → carro devolvido, reserva finalizada
            // cancelled  → reserva cancelada (pelo cliente ou admin)
            $table->enum('status', [
                'pending',
                'confirmed',
                'active',
                'completed',
                'cancelled'
            ])->default('pending');

            // Observações opcionais (ex: "cliente pediu cadeirinha infantil")
            $table->text('notes')->nullable();

            $table->timestamps();

            // ÍNDICE COMPOSTO: acelera a consulta de disponibilidade
            // Quando verificamos conflito de datas, sempre filtramos por
            // vehicle_id + pickup_date + return_date — este índice otimiza isso
            $table->index(['vehicle_id', 'pickup_date', 'return_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
