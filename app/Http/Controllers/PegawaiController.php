<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;

class PegawaiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $name = "Robby Kurnia Rangkuti";
        $birthdate = Carbon::create(2005, 9, 25); // contoh tanggal lahir
        $tgl_harus_wisuda = Carbon::create(2028, 9, 23); // contoh tanggal wisuda
        $current_semester = 2; // contoh semester
        $future_goal = "Menjadi Software Engineer";

        // Hitung umur
        $my_age = $birthdate->age;

        // Hobi minimal 5 item
        $hobbies = [
            "Membaca",
            "Coding",
            "Gaming",
            "Olahraga",
            "Healing"
        ];

        // Hitung sisa hari menuju wisuda
        $time_to_study_left = Carbon::now()->diffInDays($tgl_harus_wisuda, false);

        // Pesan motivasi sesuai semester
        if ($current_semester < 3) {
            $message = "Masih Awal, Kejar TAK";
        } else {
            $message = "Jangan main-main, kurang-kurangi main game!";
        }
        return view('pegawai', [
            "name" => $name,
            "my_age" => $my_age,
            "hobbies" => $hobbies,
            "tgl_harus_wisuda" => $tgl_harus_wisuda->toDateString(),
            "time_to_study_left" => $time_to_study_left,
            "current_semester" => $current_semester,
            "message" => $message,
            "future_goal" => $future_goal
        ]);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
