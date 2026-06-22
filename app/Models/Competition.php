<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Competition extends Model
{
    protected $fillable = [
        'title', 'type', 'rules', 'topic', 'prize',
        'start_date', 'end_date', 'duration_minutes', 'winner_id',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date'   => 'datetime',
    ];

    public function winner()
    {
        return $this->belongsTo(User::class, 'winner_id');
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }
}