<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * SEEDER: UserSeeder
 *
 * Cria o admin principal e clientes fictícios para testes.
 * As senhas são 'password' (padrão do Laravel para desenvolvimento).
 * O campo 'password' é hasheado automaticamente pelo $casts do Model.
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Administrador da locadora (login de teste)
        User::create([
            'name'     => 'Administrador',
            'email'    => 'admin@locafacil.com',
            'password' => 'password',
            'role'     => 'admin',
            'phone'    => '(18) 99999-0000',
            'cpf'      => '000.000.000-00',
        ]);

        // Clientes fictícios para popular o sistema
        $clients = [
            [
                'name'  => 'João Silva',
                'email' => 'joao@email.com',
                'phone' => '(11) 98765-4321',
                'cpf'   => '111.222.333-44',
            ],
            [
                'name'  => 'Maria Oliveira',
                'email' => 'maria@email.com',
                'phone' => '(21) 91234-5678',
                'cpf'   => '222.333.444-55',
            ],
            [
                'name'  => 'Carlos Santos',
                'email' => 'carlos@email.com',
                'phone' => '(31) 99876-5432',
                'cpf'   => '333.444.555-66',
            ],
            [
                'name'  => 'Ana Costa',
                'email' => 'ana@email.com',
                'phone' => '(41) 98765-1234',
                'cpf'   => '444.555.666-77',
            ],
            [
                'name'  => 'Pedro Ferreira',
                'email' => 'pedro@email.com',
                'phone' => '(51) 97654-3210',
                'cpf'   => '555.666.777-88',
            ],
        ];

        foreach ($clients as $client) {
            User::create(array_merge($client, [
                'password' => 'password',
                'role'     => 'client',
            ]));
        }
    }
}
