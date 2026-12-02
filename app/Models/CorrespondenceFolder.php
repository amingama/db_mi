<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CorrespondenceFolder extends Model
{
    use HasFactory;

    protected $table = 'correspondence_folders';

    protected $guarded = ['id'];

    public function parent()
    {
        return $this->belongsTo(CorrespondenceFolder::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(CorrespondenceFolder::class, 'parent_id')->orderBy('name', 'asc');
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

    public function incomingLetters()
    {
        return $this->hasMany(CorrespondenceIncoming::class, 'folder_id');
    }

    public function outgoingLetters()
    {
        return $this->hasMany(CorrespondenceOutgoing::class, 'folder_id');
    }

    public function permissions()
    {
        return $this->hasMany(CorrespondenceFolderPermission::class, 'folder_id');
    }
}
