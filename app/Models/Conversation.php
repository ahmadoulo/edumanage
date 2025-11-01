<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    use HasFactory;

    protected $fillable = [
        'sender_id',
        'receiver_id',
    ];

    // Sender of the conversation
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    // Receiver of the conversation
    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    // Messages in this conversation
    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    // Optional: get the other participant (not the current user)
    public function getOtherParticipant(User $currentUser)
    {
        return $this->sender_id === $currentUser->id ? $this->receiver : $this->sender;
    }

    public static function between($user1Id, $user2Id)
    {
        return self::where(function ($query) use ($user1Id, $user2Id) {
            $query->where('sender_id', $user1Id)
                ->where('receiver_id', $user2Id);
        })->orWhere(function ($query) use ($user1Id, $user2Id) {
            $query->where('sender_id', $user2Id)
                ->where('receiver_id', $user1Id);
        })->with('messages')->first();
    }
}
