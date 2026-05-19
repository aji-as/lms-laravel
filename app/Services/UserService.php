<?php



namespace App\Services;

use App\Repositories\Contract\UserRepositoryInterface;

class UserService{
    protected $userRepository;


    public function __construct( UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

   


}

