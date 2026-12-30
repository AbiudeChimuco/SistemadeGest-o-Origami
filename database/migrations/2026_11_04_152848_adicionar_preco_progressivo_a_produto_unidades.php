
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produto_unidades', function (Blueprint $table) {
            $table->boolean('permite_preco_progressivo')
                ->default(false)
                ->after('principal_venda');
        });

        // Preservar a configuração de preços progressivos existente.
        $unidades = DB::table('produto_unidades')
            ->join('produtos', 'produtos.id', '=', 'produto_unidades.produto_id')
            ->select(
                'produto_unidades.id',
                'produtos.permite_preco_progressivo'
            )
            ->get();

        foreach ($unidades as $unidade) {
            DB::table('produto_unidades')
                ->where('id', $unidade->id)
                ->update([
                    'permite_preco_progressivo' =>
                        $unidade->permite_preco_progressivo,
                ]);
        }
    }

    public function down(): void
    {
        Schema::table('produto_unidades', function (Blueprint $table) {
            $table->dropColumn('permite_preco_progressivo');
        });
    }
};
