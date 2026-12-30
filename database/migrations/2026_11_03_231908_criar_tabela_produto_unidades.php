<?php



use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produto_unidades', function (Blueprint $table) {
            $table->id();

            $table->foreignId('produto_id')
                ->constrained('produtos')
                ->cascadeOnDelete();

            $table->foreignId('unidade_medida_id')
                ->constrained('unidades_medida')
                ->restrictOnDelete();

            // Quantas unidades base existem nesta unidade.
            $table->decimal('fator_conversao', 15, 4)->default(1);

            // Define se esta unidade pode ser utilizada na compra.
            $table->boolean('permite_compra')->default(false);

            // Define se esta unidade pode ser utilizada na venda.
            $table->boolean('permite_venda')->default(false);

            // Identifica a unidade principal de compra ou venda.
            $table->boolean('principal_compra')->default(false);
            $table->boolean('principal_venda')->default(false);

            $table->boolean('ativo')->default(true);

            $table->timestamps();

            $table->unique(
                ['produto_id', 'unidade_medida_id'],
                'produto_unidade_unica'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produto_unidades');
    }
};
