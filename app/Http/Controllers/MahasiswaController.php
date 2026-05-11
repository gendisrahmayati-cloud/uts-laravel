<?php 

namespace App\Http\Controllers; 

use Illuminate\Http\Request; 

class MahasiswaController extends Controller 
{ 
     // Method untuk halaman daftar mahasiswa 
    public function index() 
    { 
      $mahasiswa = [ 
        ['nim' => '2301', 'nama' => 'Andi', 'status' => 'Aktif'], 
        ['nim' => '2302', 'nama' => 'Budi', 'status' => 'Cuti'], 
        ['nim' => '2303', 'nama' => 'Citra', 'status' => 'Aktif'], 
      ]; 
      return view('mahasiswa', ['dataMahasiswa' => $mahasiswa]); 
    } 

    // Method untuk halaman detail mahasiswa dengan parameter 
    public function detail($mahasiswa) 
    { 
        return "Menampilkan detail data mahasiswa dengan Nama: " . $mahasiswa; 
    } 
}