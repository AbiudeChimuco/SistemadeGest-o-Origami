<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('precos_produto_unidades', function (Blueprint $table) {
            $table->id();

            $table->foreignId('produto_unidade_id')
                ->constrained('produto_unidades')
                ->restrictOnDelete();

            // Modalidade de formação do preço.
            $table->enum('tipo_preco', [
                'fixo',
                'acrescimo_quantidade',
                'escaloes',
                'pacote',
            ]);

            // Preço normal ou preço da primeira unidade.
            $table->decimal('preco_base', 15, 2)->nullable();

            // Valor acrescentado por cada unidade adicional.
            $table->decimal('acrescimo_por_unidade', 15, 2)->nullable();

            // Período de validade da regra comercial.
            $table->date('vigencia_inicio');

            $table->date('vigencia_fim')->nullable();

            $table->boolean('ativo')->default(true);

            $table->timestamps();

            $table->index(
                ['produto_unidade_id', 'ativo'],
                'preco_produto_unidade_ativo'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('precos_produto_unidades');
    }
};
