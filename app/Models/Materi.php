<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    protected $fillable = [
        'title',
        'content',
        'file'
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'class_id');
    }
}
