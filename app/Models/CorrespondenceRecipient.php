<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CorrespondenceRecipient extends Model
{
    use HasFactory;

    protected $table = 'correspondence_recipients';

    protected $guarded = ['id'];

    protected $casts = [
        'received_at' => 'datetime',
    ];

    public function outgoing()
    {
        return $this->belongsTo(CorrespondenceOutgoing::class, 'outgoing_id');
    }

    public function diresaunGeral()
    {
        return $this->belongsTo(DiresaunGeral::class, 'diresaun_geral_id');
    }

    public function diresaunNacional()
    {
        return $this->belongsTo(DiresaunNacional::class, 'diresaun_nacional_id');
    }

    public function departamento()
    {
        return $this->belongsTo(Departamento::class, 'departamento_id');
    }

    public function seccao()
    {
        return $this->belongsTo(Seccao::class, 'seccao_id');
    }

    public function externalInstitution()
    {
        return $this->belongsTo(CorrespondenceExternalInstitution::class, 'external_institution_id');
    }
}
