<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Candidate extends Model
{
    use HasFactory;

    protected $table = 'candidates';

    protected $primaryKey = 'id';

    protected $fillable = [
        'name',
        'picture',
        'election_number',
        'total_voter',
        'polling_category_id', // jangan lupa tambahin biar bisa mass assign
    ];

    /**
     * Kandidat berada di kategori polling tertentu
     */
    public function category()
    {
        return $this->belongsTo(PollingCategory::class, 'polling_category_id');
    }

    /**
     * Semua vote yang memilih kandidat ini
     */
    public function votes()
    {
        return $this->hasMany(Vote::class, 'candidate_id');
    }

    /**
     * Semua user (voters) yang memilih kandidat ini
     */
    public function voters()
    {
        return $this->belongsToMany(User::class, 'votes', 'candidate_id', 'user_id');
    }
}
