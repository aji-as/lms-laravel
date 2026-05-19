<?php

namespace App\Http\Controllers\Home;

use App\Models\AnggotaKelas;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FollowcClassController
{
    public function join(Request $request)
    {
        $data = $request->validate([
            "code" => "required|string|max:6"
        ]);

        // cari kelas berdasarkan kode
        $kelas = Kelas::where('code', $data['code'])->first();



        // jika kelas tidak ditemukan
        if (!$kelas) {

            return back()->with('error', 'Kode kelas tidak ditemukan');

        }

        if(Auth::id() === $kelas->teacher_id){
             return back()->with('error', 'Anda telah mengikuti kelas ini');
        }

        $isJoin = AnggotaKelas::where('user_id', Auth::id())
            ->where('class_id', $kelas->id)
            ->exists();

        if ($isJoin) {

            return back()->with('error', 'Anda telah mengikuti kelas ini');

        }

        try {

            // simpan anggota kelas
            AnggotaKelas::create([
                'user_id' => Auth::id(),
                'class_id' => $kelas->id
            ]);

            return back()->with(
                'success',
                'Anda berhasil bergabung'
            );

        } catch (\Exception $e) {

            return back()->with(
                'error',
                $e->getMessage()
            );

        }
    }
}