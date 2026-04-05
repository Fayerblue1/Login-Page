<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about()
    {
        $nama_sekolah = "SMA Mancing Bersama";

        $daftar_guru = [
            "Budi Handoko" => "Matematika",
            "Siti Suharji" => "Biologi",
            "Bambang Cleo" => "Bahasa Inggris"
        ];

        return view('about', [
            'sekolah' => $nama_sekolah,
            'guru' => $daftar_guru

        ]);
    }
}
