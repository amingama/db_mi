<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmergencyAuthorizationEmployee extends Model
{
    use HasFactory;

    protected $table = 'emergency_authorization_employees';

    protected $guarded = ['id'];

    public function authorization()
    {
        return $this->belongsTo(EmergencyAttendanceAuthorization::class, 'authorization_id');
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
