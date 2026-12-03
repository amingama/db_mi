<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MapaFerias extends Model
{
    use HasFactory;

    protected $table = 'mapa_ferias';

    protected $guarded = ['id'];

    protected $casts = [
        'loron_hahu'          => 'date',
        'data_remata'         => 'date',
        'data_hahu_servico'   => 'date',
        'total_loron'         => 'integer',
        'total_loron_licenca' => 'integer',
        'restu_loron_licenca' => 'integer',
    ];

    public function funcionario()
    {
        return $this->belongsTo(Funcionario::class, 'funsionariu_id', 'id');
    }

    /**
     * Leave balance status indicator: negativu | hotu | besik_hotu | disponivel.
     */
    public function getBalanceStatusAttribute(): string
    {
        $restu = (int) $this->restu_loron_licenca;
        if ($restu < 0) {
            return 'negativu';
        }
        if ($restu <= 0) {
            return 'hotu';
        }
        if ($restu <= 5) {
            return 'besik_hotu';
        }
        return 'disponivel';
    }
}
