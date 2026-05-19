<?php

namespace App\Http\Controllers\Home;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    protected $userRepository;

    public function __construct(UserRepository $userRepository )
    {
        $this->userRepository = $userRepository;
    }

    public function index()
    {   
        $id = Auth::id();
        $followingClass = $this->userRepository->getLatestClass($id)['followClass'];
        $myClass = $this->userRepository->getLatestClass($id)["myClass"];
        return view('home.index', compact("myClass", "followingClass"));
    }

    public function myClass(){
        $allUser = User::all();
        $myClass = $this->userRepository
        ->getMyClass(Auth::id())
        ->get();
        return view('home.myclass', compact("myClass", "allUser"));
    }

    public function followClass(){
        $followClass = $this->userRepository
        ->getFollowClass(Auth::id())
        ->get();

        return view("home.followclass", compact("followClass"));
    }

}