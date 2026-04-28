<?php

namespace Database\Factories;

use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Vehicle>
 */
class VehicleFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<\App\Models\Vehicle>
     */
    protected $model = Vehicle::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $profiles = [
            [
                'brand' => 'Chevrolet',
                'model' => 'Creta',
                'description' => 'Muito melhor que Renault Kwid, pelo menos na opiniao do dono. Carro velho de garagem, unico dono, placa de Belo Horizonte e revisoes feitas em concessionaria.',
            ],
            [
                'brand' => 'Renault',
                'model' => 'Kwid',
                'description' => 'Descricao de anuncio: lembra um Toyota Corolla quando esta limpo e de longe. Seminovo, uso urbano em Campinas, ex-motorista de aplicativo e muito economico.',
            ],
            [
                'brand' => 'Toyota',
                'model' => 'Corolla',
                'description' => 'O dono insiste que entrega sensacao de Jeep Compass na estrada. Carro novo, segundo dono, interior de couro, rodou mais tempo em Curitiba do que na estrada.',
            ],
            [
                'brand' => 'Honda',
                'model' => 'Civic',
                'description' => 'Compacto com alma de Volkswagen Golf, segundo o ultimo anuncio. Unico dono, baixissima quilometragem, veio de Florianopolis e sempre dormiu em garagem coberta.',
            ],
            [
                'brand' => 'Ford',
                'model' => 'Focus',
                'description' => 'Mais economico que Fiat Pulse, pelo menos nos grupos de revenda. Carro velho mas conservado, terceiro dono, documentacao em dia, muito conhecido em Porto Alegre.',
            ],
            [
                'brand' => 'Volkswagen',
                'model' => 'Golf',
                'description' => 'Tem espaco de Hyundai Creta, mesmo sendo um hatch na teoria. Modelo seminovo, unico dono, teto solar, anunciado como ideal para quem mora em Recife.',
            ],
            [
                'brand' => 'Hyundai',
                'model' => 'HB20',
                'description' => 'Ja foi anunciado como rival direto do Nissan Sentra sem qualquer pudor. Carro de cidade, muito novo por dentro, historico de revisao em Salvador e sem leilao.',
            ],
            [
                'brand' => 'Nissan',
                'model' => 'Sentra',
                'description' => 'Sedan com fama de Onix premium no bairro. Segundo dono, blindagem removida no passado, uso familiar em Goiania e bancos impecaveis.',
            ],
            [
                'brand' => 'Fiat',
                'model' => 'Pulse',
                'description' => 'SUV urbano que jura ser melhor que Jeep Compass em vaga apertada. Carro novo de unico dono, emplacado em Sao Paulo, pacote tech e revisoes carimbadas.',
            ],
            [
                'brand' => 'Jeep',
                'model' => 'Compass',
                'description' => 'Descricao do vendedor: anda como Civic e bebe menos que Corolla. Carro velho de estrada, quarto dono, passagem por Brasilia e fama de robusto no interior.',
            ],
        ];

        $profile = fake()->randomElement($profiles);

        return [
            'brand' => $profile['brand'],
            'model' => $profile['model'],
            'year' => fake()->numberBetween(2012, (int) date('Y') + 1),
            'color' => fake()->safeColorName(),
            'description' => $profile['description'],
            'plate' => strtoupper(fake()->bothify('???-####')),
        ];
    }
}