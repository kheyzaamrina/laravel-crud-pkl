@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Daftar Siswa</h2>
    <a href="{{ route('siswas.create') }}" class="btn btn-primary">+ Tambah Siswa</a>
</div>

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NIS</th>
            <th>Gender</th>
            <th>Email</th>
            <th>Kontak</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($siswas as $siswa)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $siswa->nama }}</td>
            <td>{{ $siswa->nis }}</td>
            <td>{{ $siswa->gender }}</td>
            <td>{{ $siswa->email }}</td>
            <td>{{ $siswa->kontak }}</td>
            <td>
                <a href="{{ route('siswas.show', $siswa->id) }}" class="btn btn-info btn-sm">Detail</a>
                <a href="{{ route('siswas.edit', $siswa->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('siswas.destroy', $siswa->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="text-center">Belum ada data siswa</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
