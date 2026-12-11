<?php
namespace Database\Factories;

use App\Models\Produto;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProdutoFactory extends Factory
{
    protected $model = Produto::class;

    public function definition(): array
    {
        $tipo = fake()->randomElement(['produto', 'servico']);

        return [
            'nome' => fake()->words(2, true),
            'descricao' => fake()->sentence(),
            'tipo' => $tipo,
            'categoria' => fake()->randomElement(['Odontologia', 'Higiene', 'Equipamentos']),
            'preco' => fake()->randomFloat(2, 20, 500),
            'ativo' => true,
            'duracao' => $tipo == 'servico' ? 30 : null,
            'quantidade_estoque' => $tipo == 'produto' ? 10 : null,
        ];
    }
}
