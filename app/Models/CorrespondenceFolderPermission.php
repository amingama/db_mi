<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CorrespondenceFolderPermission extends Model
{
    use HasFactory;

    protected $table = 'correspondence_folder_permissions';

    protected $guarded = ['id'];

    protected $casts = [
        'can_view' => 'boolean',
        'can_upload' => 'boolean',
        'can_archive' => 'boolean',
        'can_delete' => 'boolean',
    ];

    public function folder()
    {
        return $this->belongsTo(CorrespondenceFolder::class, 'folder_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
