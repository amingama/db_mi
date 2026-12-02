<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NoticeCategory extends Model
{
    use HasFactory;

    protected $table = 'notice_categories';

    protected $guarded = ['id'];

    public function notices()
    {
        return $this->hasMany(Notice::class, 'category_id');
    }

    public function activeNotices()
    {
        $today = now('Asia/Dili')->toDateString();
        return $this->hasMany(Notice::class, 'category_id')
                    ->where('status', 'Publika')
                    ->where(function ($q) use ($today) {
                        $q->whereNull('data_remata_validade')
                          ->orWhere('data_remata_validade', '>=', $today);
                    });
    }
}
