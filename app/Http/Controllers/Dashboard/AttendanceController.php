<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Kelas;

class AttendanceController {


    public function index(Kelas $kelas) {
        
        return view("teacher.attendance", compact("kelas"));
    }

    public function detail(Kelas $kelas) {
        
        return view("teacher.attendance-detail", compact("kelas"));
    }
}