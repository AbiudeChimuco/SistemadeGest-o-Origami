<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produtos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('categoria_produto_id')
                ->constrained('categorias_produtos')
                ->restrictOnDelete();

            $table->foreignId('unidade_base_id')
                ->constrained('unidades_medida')
                ->restrictOnDelete();

            $table->string('codigo', 50)->unique();
            $table->string('codigo_barras', 100)->nullable()->unique();

            $table->string('nome', 150);
            $table->text('descricao')->nullable();

            // Define se o produto terá controlo de stock.
            $table->boolean('controlar_estoque')->default(true);

            // O stock será controlado sempre na unidade base.
            $table->decimal('estoque_minimo', 15, 4)->default(0);

            // Modalidade de formação do preço de venda.
           

            // Valores comerciais serão configurados na aplicação.
            $table->boolean('ativo')->default(true);

            $table->timestamps();

            $table->index('nome');
            $table->index('ativo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produtos');
    }
};
