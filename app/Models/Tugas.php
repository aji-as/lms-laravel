<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    protected $fillable = [
        "title",
        "description",
        "deadline"
    ];

    public function kelas(){
        return $this->belongsTo(kelas::class,"class_id");
    }

    public function pengumpulan(){
        return $this->hasMany(Tugas::class,"assignment_id" );
    }
}
