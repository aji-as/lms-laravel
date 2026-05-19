<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class MyClassController extends Controller{

    public function create(Request $request){

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'warna'=> 'required|string|max:50',
            'description' => 'nullable|string',
        ]);

        do {
            $code = Str::upper(Str::random(6));
        } while (Kelas::where('code', $code)->exists());

        $data['code'] = $code;
        $data['teacher_id'] = Auth::id();
        
        try {

            $kelas = Kelas::create($data);
            $kelas->anggotaKelas()->create([
                'user_id' => Auth::id(),
                'kelas_id' => $kelas->id,
                'role' => 'teacher'
            ]);

            return redirect()->back()
                ->with('success', 'Kelas berhasil dibuat');

            } catch (\Exception $e) {
                dd($e->getMessage());
            }

        
    }

}