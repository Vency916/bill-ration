<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contribution extends Model
{
    use HasFactory;

    protected $fillable = [
        'lodge_id',
        'title',
        'description',
        'bank_name',
        'account_number',
        'account_name',
        'min_amount',
        'due_date',
        'assignment_type',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];

    public function lodge()
    {
        return $this->belongsTo(Lodge::class);
    }

    public function assignments()
    {
        return $this->hasMany(ContributionAssignment::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
