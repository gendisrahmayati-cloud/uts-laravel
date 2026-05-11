@extends('layout.app')

@section('content')

<form action="/update/{{ $siswa->id }}" method="POST">

    @csrf
    @method('PUT')

    <input type="text"
           name="nama_siswa"
           value="{{ $siswa->nama_siswa }}">

    <br><br>

    <input type="text"
           name="kelas"
           value="{{ $siswa->kelas }}">

    <br><br>

    <button type="submit">
        Update
    </button>

</form>

@endsection