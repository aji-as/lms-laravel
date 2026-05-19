<?php


namespace App\Http\Controllers\Dashboard;

use App\Models\Kelas;

class TimlineController{

    public function index(Kelas $kelas) {

        return view('teacher.timline', compact('kelas'));
    }
}