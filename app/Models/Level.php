<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Levelonequestion;


class Level extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $fillable = ['name'];

    public function levelonequestions()
    {
        return $this->hasMany(Levelonequestion::class, 'level_id', 'id');
    }
}
