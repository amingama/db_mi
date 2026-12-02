<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SecurityAuditAssessment extends Model
{
    protected $table = 'security_audit_assessments';

    public $timestamps = false;

    protected $guarded = ['id'];

    protected $casts = [
        'summary_json' => 'array',
        'created_at'   => 'datetime',
    ];

    public function runner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'run_by');
    }
}
