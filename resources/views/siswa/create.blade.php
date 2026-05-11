@extends('layout.app')

@section('content')

<form action="/store" method="POST">

    @csrf

    <input type="text"
           name="nama_siswa"
           placeholder="Nama Siswa"
           value="{{ old('nama_siswa') }}">

    @error('nama_siswa')
        <small>{{ $message }}</small>
    @enderror

    <br><br>

    <input type="text"
           name="kelas"
           placeholder="Kelas"
           value="{{ old('kelas') }}">

    @error('kelas')
        <small>{{ $message }}</small>
    @enderror

    <br><br>

    <select name="ekstrakurikuler">
        <option value="">Pilih Ekskul</option>
        <option value="Pramuka">Pramuka</option>
        <option value="Kesenian">Kesenian</option>
        <option value="Olahraga">Olahraga</option>
    </select>

    <br><br>

    <input type="text"
           name="hari_latihan"
           placeholder="Hari Latihan">

    <br><br>

    <select name="status_keaktifan">
        <option value="Aktif">Aktif</option>
        <option value="Tidak Aktif">Tidak Aktif</option>
    </select>

    <br><br>

    <button type="submit">Simpan</button>

</form>

@endsection