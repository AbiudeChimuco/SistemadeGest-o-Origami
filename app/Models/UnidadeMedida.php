<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class UnidadeMedida extends Model
{
    use LogsActivity;

    protected $table = 'unidades_medida';

    protected $fillable = [
        'nome',
        'sigla',
        'tipo',
        'descricao',
        'ativo',
    ];

    protected function casts(): array
    {
        return [
            'ativo' => 'boolean',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'nome',
                'sigla',
                'tipo',
                'descricao',
                'ativo',
            ])
            ->logOnlyDirty()
            ->dontLogEmptyChanges();
    }
}
