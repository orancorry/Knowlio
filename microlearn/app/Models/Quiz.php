<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Question;
use App\Models\QuizAttempt;
use App\Models\Category;
use App\Models\User;
use App\Models\QuizBookmark;

class Quiz extends Model
{
    use HasFactory;

    protected $fillable = [
      'title',
      'description',
      'created_by',
      'category_id',
    ];

    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    public function attempts()
    {
        return $this->hasMany(\App\Models\QuizAttempt::class);
    }

    public function category()
    {
        return $this->belongsTo(\App\Models\Category::class, 'category_id');
    }

    public function bookmarks()
    {
        return $this->hasMany(QuizBookmark::class);
    }

    public function bookmarkedByUsers()
    {
        return $this->belongsToMany(User::class, 'quiz_bookmarks');
    }

    public function likes()
    {
        return $this->hasMany(\App\Models\QuizLike::class);
    }

    public function likedByUsers()
    {
        return $this->belongsToMany(\App\Models\User::class, 'quiz_likes');
    }

    public function feedback()
    {
        return $this->hasMany(\App\Models\QuizFeedback::class);
    }

    public function shares()
    {
        return $this->hasMany(\App\Models\QuizShare::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
