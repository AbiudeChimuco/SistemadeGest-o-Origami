<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Produto extends Model
{
    use LogsActivity;

    protected $table = 'produtos';

 protected $fillable = [
    'categoria_produto_id',
    'unidade_base_id',
    'codigo',
    'codigo_barras',
    'nome',
    'descricao',
    'controlar_estoque',
    'permite_preco_progressivo',
    'estoque_minimo',
    'ativo',
];
   protected function casts(): array
{
    return [
        'controlar_estoque' => 'boolean',
        'permite_preco_progressivo' => 'boolean',
        'estoque_minimo' => 'decimal:4',
        'ativo' => 'boolean',
    ];
}
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(CategoriaProduto::class, 'categoria_produto_id');
    }

    public function unidadeBase(): BelongsTo
    {
        return $this->belongsTo(UnidadeMedida::class, 'unidade_base_id');
    }

    public function unidades(): HasMany
    {
        return $this->hasMany(ProdutoUnidade::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'categoria_produto_id',
                'unidade_base_id',
                'codigo',
                'codigo_barras',
                'nome',
                'descricao',
                'controlar_estoque',
                'estoque_minimo',
                'tipo_preco',
                'ativo',
            ])
            ->logOnlyDirty()
            ->dontLogEmptyChanges();
    }
}
