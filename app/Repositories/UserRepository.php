<?php

namespace App\Repositories;

use App\Models\Kelas;
use App\Models\User;
use App\Repositories\Contract\UserRepositoryInterface;


class UserRepository implements UserRepositoryInterface
{
    public function getAllUsers(){
        return User::all();
    }
    public function getUserById($id){
        return User::findOrFail($id);
    }
    public function createUser(array $data){
        return User::create($data);
    }
    public function updateUser($id, array $data){
        $user = $this->getUserById($id);
        $user->update($data);
        return $user;
    }
    public function deleteUser($id){
        $user = $this->getUserById($id);
        $user->delete();
    }

   public function getMyClass($id)
    {
        return Kelas::withCount('anggotaKelas')
            ->where('teacher_id', $id);
    }

    public function getLatestClass($id){
        $query = $this->getFollowClass($id);
        $query2 = $this->getMyClass($id);

        $myClass = $query2
        ? $query2->latest()->take(3)->get()
        : collect();

        $followClass = $query
        ? $query->latest()->take(3)->get()
        : collect();

        return ["myClass"=> $myClass,
                "followClass"=>$followClass];
    }


    public function getFollowClass($id)
    {
        return Kelas::withCount('anggotaKelas')->whereHas('anggotaKelas', function ($q) use ($id) {
        $q->where('user_id', $id);
    });

        
        }

        
    
    
}
