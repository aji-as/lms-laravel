<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $fillable = [
        'warna',
        'name',
        'code',
        'description',
        'teacher_id',
    ];

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function kehadiran()
    {
        return $this->hasMany(Kehadiran::class, 'class_id');
    }

    public function materi()
    {
        return $this->hasMany(Materi::class, 'class_id');
    }

    public function anggotaKelas()
    {
        return $this->hasMany(AnggotaKelas::class, 'class_id');
    }

    public function nilai(){
        return $this->hasMany(Nilai::class, "class_id");
    }
}
