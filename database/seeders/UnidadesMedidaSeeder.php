<?php

namespace Database\Seeders;




use App\Models\UnidadeMedida;
use Illuminate\Database\Seeder;

class UnidadesMedidaSeeder extends Seeder
{
    public function run(): void
    {
        $unidades = [
            [
                'nome' => 'Unidade',
                'sigla' => 'un',
                'tipo' => 'unidade',
                'descricao' => 'Unidade individual de um produto.',
            ],
            [
                'nome' => 'Quilograma',
                'sigla' => 'kg',
                'tipo' => 'massa',
                'descricao' => 'Medida de massa.',
            ],
            [
                'nome' => 'Grama',
                'sigla' => 'g',
                'tipo' => 'massa',
                'descricao' => 'Medida de massa.',
            ],
            [
                'nome' => 'Litro',
                'sigla' => 'L',
                'tipo' => 'volume',
                'descricao' => 'Medida de volume.',
            ],
            [
                'nome' => 'Mililitro',
                'sigla' => 'ml',
                'tipo' => 'volume',
                'descricao' => 'Medida de volume.',
            ],
            [
                'nome' => 'Metro',
                'sigla' => 'm',
                'tipo' => 'comprimento',
                'descricao' => 'Medida de comprimento.',
            ],
            [
                'nome' => 'Centímetro',
                'sigla' => 'cm',
                'tipo' => 'comprimento',
                'descricao' => 'Medida de comprimento.',
            ],
            [
                'nome' => 'Caixa',
                'sigla' => 'cx',
                'tipo' => 'embalagem',
                'descricao' => 'Unidade de embalagem. A conversão será definida por produto.',
            ],
            [
                'nome' => 'Saco',
                'sigla' => 'sc',
                'tipo' => 'embalagem',
                'descricao' => 'Unidade de embalagem. A conversão será definida por produto.',
            ],
            [
                'nome' => 'Lote',
                'sigla' => 'lote',
                'tipo' => 'embalagem',
                'descricao' => 'Conjunto de produtos. A conversão será definida por produto.',
            ],
        ];

        foreach ($unidades as $unidade) {
            UnidadeMedida::updateOrCreate(
                ['sigla' => $unidade['sigla']],
                array_merge($unidade, ['ativo' => true])
            );
        }
    }
}
