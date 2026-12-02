<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EscalaoAvaliacao extends Model
{
    use HasFactory;

    protected $table = 'escaloes_avaliacoes';
    protected $guarded = ['id'];

    protected $casts = [
        'periodu_hahu' => 'date',
        'periodu_remata' => 'date',
        'homologacao' => 'date',
        'data_progresaun' => 'date',
        'visto' => 'boolean',
        'pontos' => 'decimal:2',
    ];

    public function funcionario()
    {
        return $this->belongsTo(Funcionario::class, 'funcionario_id', 'numero_id');
    }

    /**
     * Automatic assessment of Kualidade / Misaun from Pontus (scale 0-36 standard)
     * 0–14: Insufisiente
     * 15–23: Sufisiente
     * 24–32: Bom
     * 33–36: Muito Bom
     */
    public static function calculateKualidade($pontos): ?string
    {
        if ($pontos === null || $pontos === '') {
            return null;
        }
        $p = (float)$pontos;
        if ($p >= 0 && $p <= 14) {
            return 'Insufisiente';
        } elseif ($p >= 15 && $p <= 23) {
            return 'Sufisiente';
        } elseif ($p >= 24 && $p <= 32) {
            return 'Bom';
        } elseif ($p >= 33 && $p <= 36) {
            return 'Muito Bom';
        }
        return null;
    }
}
