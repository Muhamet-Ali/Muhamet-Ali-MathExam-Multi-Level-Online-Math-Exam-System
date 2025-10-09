<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Leveltwoquestion extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $fillable = ['question', 'answer', 'level_id', 'question_id'];

    public function levels()
    {
        return $this->belongsTo(Level::class, 'level_id', 'id');
    }
}
