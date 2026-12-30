<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class PrecoProdutoUnidade extends Model
{
    use LogsActivity;

    protected $table = 'precos_produto_unidades';

    protected $fillable = [
        'produto_unidade_id',
        'tipo_preco',
        'preco_base',
        'acrescimo_por_unidade',
        'vigencia_inicio',
        'vigencia_fim',
        'ativo',
    ];

    protected function casts(): array
    {
        return [
            'preco_base' => 'decimal:2',
            'acrescimo_por_unidade' => 'decimal:2',
            'vigencia_inicio' => 'date',
            'vigencia_fim' => 'date',
            'ativo' => 'boolean',
        ];
    }

    public function produtoUnidade(): BelongsTo
    {
        return $this->belongsTo(ProdutoUnidade::class);
    }

    /**
     * Calcula o valor total conforme a modalidade de preço.
     */
    public function calcularTotal(float $quantidade): float
    {
        if ($quantidade <= 0) {
            throw new \InvalidArgumentException(
                'A quantidade deve ser superior a zero.'
            );
        }

        $precoBase = (float) $this->preco_base;

        if ($this->tipo_preco === 'fixo') {
            return round($precoBase * $quantidade, 2);
        }

        if ($this->tipo_preco === 'acrescimo_quantidade') {
            if ($quantidade != floor($quantidade)) {
                throw new \InvalidArgumentException(
                    'O preço progressivo só permite quantidades inteiras.'
                );
            }

            $acrescimo = (float) $this->acrescimo_por_unidade;

            return round(
                $precoBase + (($quantidade - 1) * $acrescimo),
                2
            );
        }

        throw new \InvalidArgumentException(
            'Modalidade de preço desconhecida.'
        );
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly($this->fillable)
            ->logOnlyDirty()
            ->dontLogEmptyChanges();
    }
}
