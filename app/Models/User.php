<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'users';

    protected $primaryKey = 'id';

    protected $fillable = ['name', 'email', 'nip', 'password', 'role'];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Relasi: User punya banyak vote (bisa ikut banyak polling)
     */
    public function votes()
    {
        return $this->hasMany(Vote::class, 'user_id');
    }

    /**
     * Relasi: User ke Candidate melalui Vote
     */
    public function candidates()
    {
        return $this->belongsToMany(Candidate::class, 'votes', 'user_id', 'candidate_id')
            ->withTimestamps();
    }

    /**
     * Relasi: User ke PollingCategory melalui Vote
     */
    public function pollingCategories()
    {
        return $this->belongsToMany(PollingCategory::class, 'votes', 'user_id', 'polling_category_id')
            ->withTimestamps();
    }
}
