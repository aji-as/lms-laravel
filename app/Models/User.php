<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */

    protected $fillable = [
        "name",
        "email",
        "password"
        
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function anggotaKelas()  {
        return $this->hasMany(AnggotaKelas::class, "class_id");
    }

    public function kelas(){
        return $this->hasMany(Kelas::class, "teacher_id");
    }


    public function nilai(){
        return $this->hasMany(Nilai::class,"user_id" );
    }

    public function pengumpulan(){
        return $this->hasMany(Pengumpulan::class, "user_id");
    }

    public function detailKehadiran(){
        return $this->hasMany(DetailKehadiran::class, "user_id");
    }

}
