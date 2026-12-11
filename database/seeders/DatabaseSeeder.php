<?php
namespace Database\Seeders;

use App\Models\User;
use App\Models\Paciente;
use App\Models\Produto;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@sorrisopleno.com'],
            [
                'name' => 'Administrador',
                'password' => 'Senha123!'
            ]
        );

        Paciente::factory(10)->create();

        Produto::factory(10)->create();
    }
}
