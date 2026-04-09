<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * MIGRATION: Adiciona campos extras à tabela 'users'
 *
 * O Laravel Breeze já cria a tabela 'users' com id, name, email e password.
 * Esta migration ADICIONA os campos que precisamos para o sistema de locadora:
 * - role: define se o usuário é 'client' (padrão) ou 'admin'
 * - phone: telefone de contato (opcional)
 * - cpf: documento do cliente (opcional, mas único se preenchido)
 *
 * Por que uma migration separada?
 * Porque o Breeze já gera a migration de users. Em vez de modificar o arquivo
 * dele (o que pode causar conflitos), criamos uma migration complementar.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // enum() cria uma coluna que só aceita os valores listados
            // default('client') → todo usuário novo é cliente por padrão
            $table->enum('role', ['client', 'admin'])->default('client')->after('password');

            // nullable() → o campo não é obrigatório no cadastro
            $table->string('phone', 20)->nullable()->after('role');

            // unique() → não permite dois usuários com o mesmo CPF
            // nullable() → não obrigatório (cliente pode preencher depois)
            $table->string('cpf', 14)->nullable()->unique()->after('phone');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'phone', 'cpf']);
        });
    }
};
