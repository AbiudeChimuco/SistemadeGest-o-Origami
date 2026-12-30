<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class ProdutoUnidade extends Model
{
    protected $table = 'produto_unidades';

    protected $fillable = [
        'produto_id',
        'unidade_medida_id',
        'fator_conversao',
        'permite_compra',
        'permite_venda',
        'principal_compra',
        'principal_venda',
        'permite_preco_progressivo',
        'ativo',
    ];

    protected function casts(): array
    {
        return [
            'fator_conversao' => 'decimal:4',
            'permite_compra' => 'boolean',
            'permite_venda' => 'boolean',
            'principal_compra' => 'boolean',
            'principal_venda' => 'boolean',
            'permite_preco_progressivo' => 'boolean',
            'ativo' => 'boolean',
        ];
    }

    public function produto(): BelongsTo
    {
        return $this->belongsTo(Produto::class);
    }

    public function unidadeMedida(): BelongsTo
    {
        return $this->belongsTo(UnidadeMedida::class);
    }

    public function precos(): HasMany
    {
        return $this->hasMany(PrecoProdutoUnidade::class);
    }


    
public function converterParaUnidadeBase(float $quantidade): float
{
    if ($quantidade <= 0) {
        throw new \InvalidArgumentException(
            'A quantidade deve ser superior a zero.'
        );
    }

    $fator = (float) $this->fator_conversao;

    if ($fator <= 0) {
        throw new \InvalidArgumentException(
            'O factor de conversão deve ser superior a zero.'
        );
    }

    return round($quantidade * $fator, 4);
}


   
public function precoVigente(?Carbon $data = null): ?PrecoProdutoUnidade
{
    $data = $data ?? now();

    $tipoPreco = $this->permite_preco_progressivo
        ? 'acrescimo_quantidade'
        : 'fixo';

    return $this->precos()
        ->where('ativo', true)
        ->where('tipo_preco', $tipoPreco)
        ->whereDate('vigencia_inicio', '<=', $data)
        ->where(function ($query) use ($data) {
            $query->whereNull('vigencia_fim')
                ->orWhereDate('vigencia_fim', '>=', $data);
        })
        ->orderByDesc('vigencia_inicio')
        ->first();
}

}
