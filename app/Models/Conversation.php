<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    use HasFactory;

    protected $table = 'conversations';

    protected $guarded = ['id'];

    protected $casts = [
        'last_message_at' => 'datetime',
    ];

    public function members()
    {
        return $this->hasMany(ConversationMember::class, 'conversation_id');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'conversation_members', 'conversation_id', 'user_id')
                    ->withPivot(['role', 'is_muted', 'last_read_message_id', 'last_read_at'])
                    ->withTimestamps();
    }

    public function messages()
    {
        return $this->hasMany(Message::class, 'conversation_id')->orderBy('created_at', 'asc');
    }

    public function lastMessage()
    {
        return $this->belongsTo(Message::class, 'last_message_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function isGroup(): bool
    {
        return $this->type === 'group';
    }

    public function isDirect(): bool
    {
        return $this->type === 'direct';
    }

    /**
     * Get or create a direct conversation between two users
     */
    public static function getOrCreateDirect($user1, $user2): self
    {
        $id1 = $user1 instanceof User ? $user1->id : (int)$user1;
        $id2 = $user2 instanceof User ? $user2->id : (int)$user2;

        $convId = \Illuminate\Support\Facades\DB::table('conversations as c')
            ->join('conversation_members as m1', 'c.id', '=', 'm1.conversation_id')
            ->join('conversation_members as m2', 'c.id', '=', 'm2.conversation_id')
            ->where('c.type', 'direct')
            ->where('m1.user_id', $id1)
            ->where('m2.user_id', $id2)
            ->value('c.id');

        if ($convId) {
            return self::find($convId);
        }

        $conversation = self::create([
            'type' => 'direct',
            'created_by' => $id1,
        ]);

        ConversationMember::create([
            'conversation_id' => $conversation->id,
            'user_id' => $id1,
            'role' => 'member',
        ]);

        ConversationMember::create([
            'conversation_id' => $conversation->id,
            'user_id' => $id2,
            'role' => 'member',
        ]);

        return $conversation;
    }

    /**
     * Get the conversation display title for a specific user
     */
    public function getDisplayTitle($userOrId): string
    {
        if ($this->isGroup()) {
            return $this->title ?: 'Grupu Sem Títlu';
        }

        $userId = $userOrId instanceof User ? $userOrId->id : (int)$userOrId;
        $otherMember = $this->members()->where('user_id', '!=', $userId)->with('user')->first();
        if ($otherMember && $otherMember->user) {
            return $otherMember->user->name;
        }

        return 'Komunikasaun Privadu';
    }

    /**
     * Get the other user in a direct chat
     */
    public function getOtherUser($userOrId): ?User
    {
        if ($this->isGroup()) return null;
        $userId = $userOrId instanceof User ? $userOrId->id : (int)$userOrId;
        $otherMember = $this->members()->where('user_id', '!=', $userId)->with('user')->first();
        return $otherMember ? $otherMember->user : null;
    }

    /**
     * Get avatar url for conversation
     */
    public function getDisplayAvatar($userOrId): string
    {
        if ($this->isGroup()) {
            if ($this->avatar && file_exists(public_path($this->avatar))) {
                return asset($this->avatar);
            }
            return 'https://ui-avatars.com/api/?name=' . urlencode($this->title ?: 'Grupu') . '&background=198754&color=fff&size=128';
        }

        $other = $this->getOtherUser($userOrId);
        return $other ? $other->avatar_url : 'https://ui-avatars.com/api/?name=Chat&background=6c757d&color=fff&size=128';
    }

    /**
     * Count unread messages for a specific user
     */
    public function unreadCountFor($userOrId): int
    {
        $userId = $userOrId instanceof User ? $userOrId->id : (int)$userOrId;
        $member = $this->members()->where('user_id', $userId)->first();
        if (!$member) return 0;

        $query = $this->messages()->where('user_id', '!=', $userId)->where('is_deleted', false);

        if ($member->last_read_message_id) {
            $query->where('id', '>', $member->last_read_message_id);
        } elseif ($member->last_read_at) {
            $query->where('created_at', '>', $member->last_read_at);
        }

        return $query->count();
    }
}
