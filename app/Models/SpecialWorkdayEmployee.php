<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpecialWorkdayEmployee extends Model
{
    use HasFactory;

    protected $table = 'special_workday_employees';

    protected $guarded = ['id'];

    public function authorization()
    {
        return $this->belongsTo(SpecialWorkdayAuthorization::class, 'special_workday_id');
    }

    public function funcionario()
    {
        return $this->belongsTo(Funcionario::class, 'funcionario_id', 'numero_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
