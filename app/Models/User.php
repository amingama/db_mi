<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'employee_id',
        'status',
        'presence_status',
        'last_seen_at',
        'avatar',
        'last_login_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_otp_code',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at'         => 'datetime',
            'last_login_at'             => 'datetime',
            'last_seen_at'              => 'datetime',
            'two_factor_enabled'        => 'boolean',
            'two_factor_otp_expires_at' => 'datetime',
            'password'                  => 'hashed',
        ];
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'superadmin';
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['superadmin', 'admin']);
    }

    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    public function funcionario()
    {
        return $this->belongsTo(Funcionario::class, 'employee_id', 'numero_id');
    }

    public function getFuncionarioRecord()
    {
        if ($this->funcionario) {
            return $this->funcionario;
        }

        if (!empty($this->employee_id)) {
            $rec = Funcionario::where('numero_id', $this->employee_id)
                ->orWhere('id', $this->employee_id)
                ->first();
            if ($rec) {
                return $rec;
            }
        }

        if (!empty($this->name)) {
            $cleanName = trim(preg_replace('/\s*\(.*?\)\s*/', '', $this->name));
            if (!empty($cleanName) && strlen($cleanName) >= 4) {
                $rec = Funcionario::where('naran_kompletu', 'LIKE', '%' . $cleanName . '%')->first();
                if ($rec) {
                    return $rec;
                }
            }
        }

        return null;
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            'superadmin' => 'Super Administrador',
            'admin' => 'Administrador',
            'user' => 'Utilizador (Konsulta)',
            default => 'Utilizador',
        };
    }

    /* -----------------------------------------------------------------
     | Internal Messaging System Relationships & Helpers
     | ----------------------------------------------------------------- */

    public function conversations()
    {
        return $this->belongsToMany(Conversation::class, 'conversation_members', 'user_id', 'conversation_id')
                    ->withPivot(['role', 'is_muted', 'last_read_message_id', 'last_read_at'])
                    ->withTimestamps();
    }

    public function conversationMembers()
    {
        return $this->hasMany(ConversationMember::class, 'user_id');
    }

    public function messages()
    {
        return $this->hasMany(Message::class, 'user_id');
    }

    public function starredMessages()
    {
        return $this->hasMany(MessageStarred::class, 'user_id');
    }

    public function getAvatarUrlAttribute(): string
    {
        if (!empty($this->avatar) && file_exists(public_path($this->avatar))) {
            return asset($this->avatar);
        }

        $f = $this->getFuncionarioRecord();
        if ($f && !empty($f->fotografia) && file_exists(public_path($f->fotografia))) {
            return asset($f->fotografia);
        }

        foreach (['png', 'jpg', 'jpeg', 'webp'] as $ext) {
            $path = 'uploads/avatars/avatar_' . $this->id . '.' . $ext;
            if (file_exists(public_path($path))) {
                return asset($path);
            }
        }

        $bg = match ($this->role) {
            'superadmin' => 'c8102e',
            'admin' => '0b3c68',
            default => '198754'
        };

        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=' . $bg . '&color=fff&size=128&bold=true';
    }

    public function getIsOnlineAttribute(): bool
    {
        if ($this->presence_status === 'offline') return false;
        if (!$this->last_seen_at) return false;
        return $this->last_seen_at->gt(now()->subMinutes(3));
    }

    public function getPresenceLabelAttribute(): string
    {
        if ($this->presence_status === 'busy') return 'Busy / Ocupado';
        if ($this->presence_status === 'away') return 'Away / Ausente';
        if ($this->is_online) return 'Online';
        if ($this->last_seen_at) {
            return 'Visto ikus: ' . $this->last_seen_at->format('d/m H:i');
        }
        return 'Offline';
    }

    public function unreadMessagesCount(): int
    {
        $convIds = $this->conversationMembers()->pluck('conversation_id');
        if ($convIds->isEmpty()) return 0;

        $members = $this->conversationMembers()->get()->keyBy('conversation_id');

        $unread = 0;
        foreach ($convIds as $cid) {
            $m = $members[$cid] ?? null;
            $q = Message::where('conversation_id', $cid)
                ->where('user_id', '!=', $this->id)
                ->where('is_deleted', false);

            if ($m && $m->last_read_message_id) {
                $q->where('id', '>', $m->last_read_message_id);
            } elseif ($m && $m->last_read_at) {
                $q->where('created_at', '>', $m->last_read_at);
            }
            $unread += $q->count();
        }

        return $unread;
    }

    /* -----------------------------------------------------------------
     | Papan Informasaun Digital (Digital Notice Board) Helpers
     | ----------------------------------------------------------------- */

    public function noticeReads()
    {
        return $this->hasMany(NoticeRead::class, 'user_id');
    }

    public function publishedNotices()
    {
        return $this->hasMany(Notice::class, 'user_id');
    }

    public function canManageNotices(): bool
    {
        if ($this->isAdmin()) return true;

        $func = $this->getFuncionarioRecord();
        if (!$func) return false;

        $kargo = strtolower($func->kargo_actual ?? $func->cargo ?? '');
        $allowedKeywords = ['diretor', 'diretora', 'inspector', 'inspectora', 'chefe', 'xefe'];
        foreach ($allowedKeywords as $kw) {
            if (str_contains($kargo, $kw)) return true;
        }

        return false;
    }

    public function unreadNoticesCount(): int
    {
        $today = \Carbon\Carbon::now('Asia/Dili')->toDateString();
        $readNoticeIds = $this->noticeReads()->pluck('notice_id');

        return Notice::where('status', 'Publika')
            ->where(function ($q) use ($today) {
                $q->whereNull('data_remata_validade')
                  ->orWhere('data_remata_validade', '>=', $today);
            })
            ->whereNotIn('id', $readNoticeIds)
            ->count();
    }
}
