<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PollingCategory extends Model
{
    use HasFactory;

    protected $table = 'polling_categories';

    protected $primaryKey = 'id';

    protected $fillable = ['name', 'description', 'status'];

    /**
     * Relasi ke Candidate
     * Satu kategori punya banyak kandidat
     */
    public function candidates()
    {
        return $this->hasMany(Candidate::class, 'polling_category_id');
    }
    public function criteria()
    {
        return $this->hasMany(Criteria::class);
    }
}
