<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function contribution()
    {
        return $this->belongsTo(Contribution::class);
    }

    public function resident()
    {
        return $this->belongsTo(Resident::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}
