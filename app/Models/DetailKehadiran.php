<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailKehadiran extends Model
{
    protected $fillable = [
        "status"
    ];

    public function kehadiran()
    {
        return $this->belongsTo(Kehadiran::class, 'attendance_id');
    }

    public function anggotaKelas()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
