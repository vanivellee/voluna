<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'slug'];

    public function activities()
    {
        return $this->hasMany(Activity::class);
    }

    public function badgeClass(): string
    {
        return match ($this->slug) {
            'lingkungan' => 'v-badge-green',
            'pendidikan', 'kesehatan' => 'v-badge-blue',
            'sosial', 'bencana-alam' => 'v-badge-red',
            default => 'v-badge-neutral',
        };
    }
}