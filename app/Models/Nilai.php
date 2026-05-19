<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    protected $fillable = [
        "total_score"
    ];


    public function kelas(){
        return $this->belongsTo(Kelas::class, "class_id");
    }

    public function anggotaKelas(){
        return $this->belongsTo(User::class, "user_id" );
    }
}
