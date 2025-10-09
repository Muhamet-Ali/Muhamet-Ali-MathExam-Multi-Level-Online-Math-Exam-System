<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Score extends Model
{
    use HasFactory;

    protected $fillable = ['student_id', 'level_id', 'score'];

    public function Level()
    {
        // level_id bu modelde, levels tablosundaki id'ye bağlanıyor
        return $this->belongsTo(Level::class, 'level_id', 'id');
    }

    public function User()
    {
        // student_id bu modelde, users tablosundaki id'ye bağlanıyor
        return $this->belongsTo(User::class, 'student_id', 'id');
    }
}
