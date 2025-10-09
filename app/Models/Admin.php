<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $table = 'admins'; // tablo adı
    protected $primaryKey = 'id'; // primary key
    public $timestamps = false;   // created_at, updated_at yoksa false

    protected $fillable = [
        'adminName',
        'adminPassword',
    ];
}
