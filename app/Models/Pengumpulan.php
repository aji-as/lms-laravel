<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengumpulan extends Model
{
    protected $fillable = [
        "file",
        "link",
        "grade",
        "comment",
        "is_late",
    ];


    public function tugas(){
        return $this->belongsTo(Tugas::class,"assignment_id" );
    }

    public function anggotaKelas(){
        return $this->belongsTo(User::class,"user_id" );
    }
}
