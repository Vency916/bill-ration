<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function lodge()
    {
        return $this->belongsTo(Lodge::class);
    }

    public function residents()
    {
        return $this->hasMany(Resident::class);
    }

    public function assignments()
    {
        return $this->morphMany(ContributionAssignment::class, 'contributable');
    }
}
