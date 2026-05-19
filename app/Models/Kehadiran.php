<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kehadiran extends Model
{
    protected $fillable = [
        'date',
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'class_id');
    }

    public function detailKehadiran()
    {
        return $this->hasMany(DetailKehadiran::class, 'attendance_id');
    }

}
