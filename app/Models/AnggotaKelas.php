<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnggotaKelas extends Model
{
    protected $fillable = [
        "role",
        "class_id",
        "user_id"

    ];


    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'class_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    
}
