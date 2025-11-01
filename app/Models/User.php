<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class User
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $password
 * @property \Carbon\Carbon|null $email_verified_at
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property \App\Models\Teacher|null $teacher
 * @property \App\Models\Guardian|null $guardian
 * @property \App\Models\Student|null $student
 */
class User extends Authenticatable
{
    use HasRoles, Notifiable, HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'school_id',
        'profile_image',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the teacher profile associated with the user.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function teacher()
    {
        return $this->hasOne(Teacher::class, 'user_id');
    }

    /**
     * Get the guardian profile associated with the user.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function guardian()
    {
        return $this->hasOne(Guardian::class, 'user_id');
    }

    /**
     * Get the student profile associated with the user.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function student()
    {
        return $this->hasOne(Student::class);
    }

    /**
     * Get the school that the user belongs to.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function school()
    {
        return $this->belongsTo(School::class);
    }

    /**
     * Check if the user is a SaaS owner.
     *
     * @return bool
     */
    public function isSaasOwner()
    {
        return $this->hasRole('saas_owner');
    }

    /**
     * Check if the user is a school owner.
     *
     * @return bool
     */
    public function isSchoolOwner()
    {
        return $this->hasRole('admin') && School::where('owner_id', $this->id)->exists();
    }

    public function sentConversations()
    {
        return $this->hasMany(Conversation::class, 'sender_id');
    }

    // Conversations where the user is the receiver
    public function receivedConversations()
    {
        return $this->hasMany(Conversation::class, 'receiver_id');
    }

    // All conversations (sender or receiver)
    public function conversations()
    {
        return Conversation::where('sender_id', $this->id)
            ->orWhere('receiver_id', $this->id);
    }

    // Messages sent by the user
    public function messages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }
}
