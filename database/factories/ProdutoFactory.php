<?php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProdutoFactory extends Factory
{
    public function definition(): array
    {
        $tipo = fake()->randomElement(['produto', 'servico']);

        return [
            'nome' => $tipo === 'produto'
                ? fake()->randomElement(['Escova de dentes', 'Fio dental', 'Creme dental', 'Kit de higiene bucal'])
                : fake()->randomElement(['Limpeza dentária', 'Aplicação de flúor', 'Clareamento dental', 'Avaliação odontológica']),

            'descricao' => $tipo === 'produto'
                ? 'Produto utilizado para cuidados com a higiene bucal.'
                : 'Procedimento realizado para cuidar da saúde bucal.',

            'tipo' => $tipo,
            'categoria' => $tipo === 'produto' ? 'Higiene' : 'Odontologia',
            'preco' => fake()->randomFloat(2, 30, 500),
            'ativo' => true,
            'duracao' => $tipo === 'servico' ? 30 : null,
            'quantidade_estoque' => $tipo === 'produto' ? 10 : null,
        ];
    }
}
