<?php

namespace App\Http\Controllers;
use Carbon\carbon;

use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    public function index()
    {
       $name = 'Rifqi Al Shirazi';
        $tanggal_lahir = '2006-08-14';
        $hobbies = ['Mendengar musik', 'Main game', 'Memancing', 'Berkebun', 'Coding', 'Traveling'];
        $tgl_harus_wisuda = '2028-08-30';
        $current_semester = 3;
        $future_goal = 'Menjadi system analyst ternama';

        $my_age = Carbon::parse($tanggal_lahir)->age;
        $hobbies = array_slice($hobbies, 0, 5);
        $time_to_study_left = now()->diffInDays(Carbon::parse($tgl_harus_wisuda), false);
        $semester_info = $current_semester < 3
            ? "Masih Awal, Kejar TAK"
            : "Jangan main-main, kurang-kurangi main game!";

        return view('pegawai', compact(
            'name', 'my_age', 'hobbies', 'tgl_harus_wisuda',
            'time_to_study_left', 'current_semester', 'semester_info', 'future_goal'
        ));
    }

}
