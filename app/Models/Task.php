<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'is_done',
        'due_date',
        'matkul',
    ];

    protected $casts = [
        'is_done'  => 'boolean',
        'due_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getDeadlineAttribute()
    {
        return $this->due_date;
    }
}
