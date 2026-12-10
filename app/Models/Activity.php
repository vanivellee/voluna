<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = [
        'category_id', 'title', 'organizer', 'poster', 'location',
        'registration_deadline', 'start_date', 'end_date',
        'description', 'requirements', 'registration_url', 'status', 
    ];

    protected $casts = [
        'registration_deadline' => 'date',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

}
