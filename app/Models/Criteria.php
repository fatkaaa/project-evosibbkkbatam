<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Criteria extends Model
{
    use HasFactory;

    protected $table = 'criteria';

    protected $fillable = ['polling_category_id', 'name'];

    public function category()
    {
        return $this->belongsTo(PollingCategory::class, 'polling_category_id');
    }

    public function voteScores()
    {
        return $this->hasMany(VoteScore::class);
    }
}
