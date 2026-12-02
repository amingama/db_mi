<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CorrespondenceOutgoing extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'correspondence_outgoing';

    protected $guarded = ['id'];

    protected $casts = [
        'document_date' => 'date',
        'sent_date' => 'date',
        'final_approved_at' => 'datetime',
        'anulado_at' => 'datetime',
    ];

    public function creatorUser()
    {
        return $this->belongsTo(User::class, 'creator_user_id');
    }

    public function creatorFuncionario()
    {
        return $this->belongsTo(Funcionario::class, 'creator_funcionario_id');
    }

    public function folder()
    {
        return $this->belongsTo(CorrespondenceFolder::class, 'folder_id');
    }

    public function senderDg()
    {
        return $this->belongsTo(DiresaunGeral::class, 'sender_dg_id');
    }

    public function senderDn()
    {
        return $this->belongsTo(DiresaunNacional::class, 'sender_dn_id');
    }

    public function senderDep()
    {
        return $this->belongsTo(Departamento::class, 'sender_dep_id');
    }

    public function senderSec()
    {
        return $this->belongsTo(Seccao::class, 'sender_sec_id');
    }

    public function externalInstitution()
    {
        return $this->belongsTo(CorrespondenceExternalInstitution::class, 'external_institution_id');
    }

    public function recipients()
    {
        return $this->hasMany(CorrespondenceRecipient::class, 'outgoing_id');
    }

    public function approvals()
    {
        return $this->hasMany(CorrespondenceApproval::class, 'outgoing_id')->orderBy('level', 'asc');
    }

    public function currentApproverUser()
    {
        return $this->belongsTo(User::class, 'current_approver_user_id');
    }

    public function finalApprovedByUser()
    {
        return $this->belongsTo(User::class, 'final_approved_by');
    }

    public function sentByUser()
    {
        return $this->belongsTo(User::class, 'sent_by');
    }

    public function attachments()
    {
        return $this->hasMany(CorrespondenceAttachment::class, 'correspondence_id')
            ->where('correspondence_type', 'outgoing');
    }

    public function auditLogs()
    {
        return $this->hasMany(CorrespondenceAuditLog::class, 'correspondence_id')
            ->where('correspondence_type', 'outgoing')
            ->latest();
    }

    /**
     * Generate unique reference number: KS/MI/YEAR/SEQUENCE
     */
    public static function generateReferenceNumber(): string
    {
        $year = date('Y');
        $prefix = "KS/MI/{$year}/";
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
