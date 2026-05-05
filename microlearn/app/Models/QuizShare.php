<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizShare extends Model
{
    use HasFactory;

    protected $fillable = [
        'quiz_id',
        'sender_id',
        'receiver_id',
        'message',
        'read_at',
    ];

    public function quiz()
    {
        return $this->belongsTo(\App\Models\Quiz::class);
    }

    public function sender()
    {
        return $this->belongsTo(\App\Models\User::class, 'sender_id');
    }

    public function receiver()
    {
        return $this->belongsTo(\App\Models\User::class, 'receiver_id');
    }
}
