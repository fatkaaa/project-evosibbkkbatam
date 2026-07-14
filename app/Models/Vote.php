<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vote extends Model
{
    use HasFactory;

    protected $table = 'votes';

    protected $primaryKey = 'id';

    protected $fillable = [
        'user_id',
        'voter_name',
        'voter_email',
        'candidate_id',
        'polling_category_id',
        'suggestion',
    ];

    /**
     * Relasi: Vote milik satu User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi: Vote milik satu Candidate
     */
    public function candidate()
    {
        return $this->belongsTo(Candidate::class);
    }

    /**
     * Relasi: Vote milik satu PollingCategory
     */
    public function pollingCategory()
    {
        return $this->belongsTo(PollingCategory::class);
    }

    public function scores()
    {
        return $this->hasMany(VoteScore::class);
    }
}
