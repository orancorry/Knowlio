<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Quiz;
use App\Models\QuizBookmark;
use App\Models\Category;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens;
    use HasFactory;
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'bio',
        'favourite_category_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function quizBookmarks()
    {
        return $this->hasMany(QuizBookmark::class);
    }

    public function favouriteCategory()
    {
        return $this->belongsTo(Category::class, 'favourite_category_id');
    }

    public function bookmarkedQuizzes()
    {
        return $this->belongsToMany(Quiz::class, 'quiz_bookmarks');
    }

    public function quizLikes()
    {
        return $this->hasMany(\App\Models\QuizLike::class);
    }

    public function likedQuizzes()
    {
        return $this->belongsToMany(\App\Models\Quiz::class, 'quiz_likes');
    }

    public function quizFeedback()
    {
        return $this->hasMany(\App\Models\QuizFeedback::class);
    }

    public function quizzes()
    {
        return $this->hasMany(Quiz::class, 'created_by');
    }

    public function sentQuizShares()
    {
        return $this->hasMany(\App\Models\QuizShare::class, 'sender_id');
    }

    public function receivedQuizShares()
    {
        return $this->hasMany(\App\Models\QuizShare::class, 'receiver_id');
    }

    public function following()
    {
        return $this->belongsToMany(User::class, 'follows', 'follower_id', 'followed_id')
            ->withTimestamps();
    }

    public function followers()
    {
        return $this->belongsToMany(User::class, 'follows', 'followed_id', 'follower_id')
            ->withTimestamps();
    }
}
