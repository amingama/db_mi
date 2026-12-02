<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CorrespondenceApproval extends Model
{
    use HasFactory;

    protected $table = 'correspondence_approvals';

    protected $guarded = ['id'];

    protected $casts = [
        'action_date' => 'datetime',
    ];

    public function outgoing()
    {
        return $this->belongsTo(CorrespondenceOutgoing::class, 'outgoing_id');
    }

    public function approverUser()
    {
        return $this->belongsTo(User::class, 'approver_user_id');
    }

    public function approverFuncionario()
    {
        return $this->belongsTo(Funcionario::class, 'approver_funcionario_id');
    }
}
