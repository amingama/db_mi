<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CorrespondenceIncoming extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'correspondence_incoming';

    protected $guarded = ['id'];

    protected $casts = [
        'document_date' => 'date',
        'received_date' => 'date',
    ];

    public function folder()
    {
        return $this->belongsTo(CorrespondenceFolder::class, 'folder_id');
    }

    public function registeredByUser()
    {
        return $this->belongsTo(User::class, 'registered_by');
    }

    public function senderInstitution()
    {
        return $this->belongsTo(CorrespondenceExternalInstitution::class, 'sender_institution_id');
    }

    public function senderDg()
    {
        return $this->belongsTo(DiresaunGeral::class, 'sender_unit_dg_id');
    }

    public function senderDn()
    {
        return $this->belongsTo(DiresaunNacional::class, 'sender_unit_dn_id');
    }

    public function senderDep()
    {
        return $this->belongsTo(Departamento::class, 'sender_unit_dep_id');
    }

    public function senderSec()
    {
        return $this->belongsTo(Seccao::class, 'sender_unit_sec_id');
    }

    public function targetDg()
    {
        return $this->belongsTo(DiresaunGeral::class, 'target_dg_id');
    }

    public function targetDn()
    {
        return $this->belongsTo(DiresaunNacional::class, 'target_dn_id');
    }

    public function targetDep()
    {
        return $this->belongsTo(Departamento::class, 'target_dep_id');
    }

    public function targetSec()
    {
        return $this->belongsTo(Seccao::class, 'target_sec_id');
    }

    public function targetUser()
    {
        return $this->belongsTo(User::class, 'target_user_id');
    }

    public function distributions()
    {
        return $this->hasMany(CorrespondenceDistribution::class, 'incoming_id')->latest();
    }

    public function dispositions()
    {
        return $this->hasMany(CorrespondenceDisposition::class, 'incoming_id')->latest();
    }

    public function attachments()
    {
        return $this->hasMany(CorrespondenceAttachment::class, 'correspondence_id')
            ->where('correspondence_type', 'incoming');
    }

    public function auditLogs()
    {
        return $this->hasMany(CorrespondenceAuditLog::class, 'correspondence_id')
            ->where('correspondence_type', 'incoming')
            ->latest();
    }

    /**
     * Generate unique reference number: KT/MI/YEAR/SEQUENCE
     */
    public static function generateReferenceNumber(): string
    {
        $year = date('Y');
        $prefix = "KT/MI/{$year}/";
        $last = self::withTrashed()
            ->where('reference_number', 'like', $prefix . '%')
            ->orderBy('id', 'desc')
            ->first();

        $seq = 1;
        if ($last) {
            $parts = explode('/', $last->reference_number);
            $seq = (int) end($parts) + 1;
        }

        return $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);
    }
}
