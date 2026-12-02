<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CorrespondenceDisposition extends Model
{
    use HasFactory;

    protected $table = 'correspondence_dispositions';

    protected $guarded = ['id'];

    protected $casts = [
        'deadline' => 'date',
        'disposition_date' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function incoming()
    {
        return $this->belongsTo(CorrespondenceIncoming::class, 'incoming_id');
    }

    public function authorUser()
    {
        return $this->belongsTo(User::class, 'author_user_id');
    }

    public function toUser()
    {
        return $this->belongsTo(User::class, 'to_user_id');
    }

    public function toDg()
    {
        return $this->belongsTo(DiresaunGeral::class, 'to_dg_id');
    }

    public function toDn()
    {
        return $this->belongsTo(DiresaunNacional::class, 'to_dn_id');
    }

    public function toDep()
    {
        return $this->belongsTo(Departamento::class, 'to_dep_id');
    }

    public function toSec()
    {
        return $this->belongsTo(Seccao::class, 'to_sec_id');
    }
}
