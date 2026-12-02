<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CorrespondenceExternalInstitution extends Model
{
    use HasFactory;

    protected $table = 'correspondence_external_institutions';

    protected $guarded = ['id'];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function incomingLetters()
    {
        return $this->hasMany(CorrespondenceIncoming::class, 'sender_institution_id');
    }

    public function outgoingLetters()
    {
        return $this->hasMany(CorrespondenceOutgoing::class, 'external_institution_id');
    }
}
