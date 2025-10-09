<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // 🔴 Burayı ekledik
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable // 🔴 Artık Auth çalışacak
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'age',
        'phone',
        'level_id',
        'question_count',
        'time',
        'password',
        'plain_password',
    ];

    protected $hidden = [
        'password',
        'remember_token', // 🔴 eklenebilir (session için lazım)
    ];

    // İlişkiler
    public function Score()
    {
        return $this->hasMany(Score::class, 'student_id', 'id');
    }

    public function Level()
    {
        return $this->belongsTo(Level::class);
    }
}
