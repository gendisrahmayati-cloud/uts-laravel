<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DosenController extends Controller
{
    // method 1
    public function daftarDosen()
    {
        return "Berikut adalah daftar dosen Fakultas Sains dan Teknologi UIN Salatiga";
    }

    // method 2
    public function profilDosen($nidn)
    {
        return "Menampilkan profil dosen dengan NIDN: " . $nidn;
    }
}