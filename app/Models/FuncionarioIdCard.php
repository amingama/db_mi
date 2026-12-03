<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FuncionarioIdCard extends Model
{
    use HasFactory;

    public const RAZAOS = ['Foun', 'Renova', 'Lakon'];
    public const FOTI_OPTIONS = ['Sim', 'Lae'];

    protected $table = 'funcionario_id_cards';

    protected $guarded = ['id'];

    protected $casts = [
        'data_mai_trata' => 'date',
        'data_simu'      => 'date',
        'data_emmisaun'  => 'date',
        'data_valido'    => 'date',
    ];

    public function funcionario()
    {
        return $this->belongsTo(Funcionario::class, 'funcionario_id', 'numero_id');
    }

    /**
     * Synchronize the latest ID Card Data Emmisaun & Data Valido onto the funcionarios table.
     */
    public static function syncDatesToFuncionario(Funcionario $funcionario): void
    {
        $latest = self::where('funcionario_id', $funcionario->numero_id)
            ->orderByDesc('data_emmisaun')
            ->orderByDesc('id')
            ->first();

        $funcionario->forceFill([
            'data_emmisaun' => $latest?->data_emmisaun,
            'data_valido'   => $latest?->data_valido,
        ])->saveQuietly();
    }
}
