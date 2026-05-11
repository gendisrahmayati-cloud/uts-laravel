@extends('layout.app')

@section('content')

@if(session('success'))
    <div>
        {{ session('success') }}
    </div>
@endif

<a href="/create">Tambah Data</a>

<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Kelas</th>
        <th>Ekskul</th>
        <th>Hari</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    @foreach($siswas as $siswa)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $siswa->nama_siswa }}</td>
        <td>{{ $siswa->kelas }}</td>
        <td>{{ $siswa->ekstrakurikuler }}</td>
        <td>{{ $siswa->hari_latihan }}</td>
        <td>{{ $siswa->status_keaktifan }}</td>
        <td>

            <a href="/edit/{{ $siswa->id }}">Edit</a>

            <form action="/delete/{{ $siswa->id }}" method="POST">
                @csrf
                @method('DELETE')

                <button onclick="return confirm('Yakin hapus data?')">
                    Hapus
                </button>
            </form>

        </td>
    </tr>
    @endforeach

</table>

@endsection