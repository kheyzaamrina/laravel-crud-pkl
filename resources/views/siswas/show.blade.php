@extends('layouts.app')

@section('content')
<div class="card p-4 shadow-sm border-0">
    <h2 class="fw-bold mb-4 text-success">👤 Detail Siswa</h2>

    <div class="row align-items-center">
        <div class="col-md-4 text-center">
            @if($siswa->foto)
                <img src="{{ asset('storage/' . $siswa->foto) }}" 
                     alt="Foto {{ $siswa->nama }}" 
                     class="img-thumbnail shadow-sm rounded" 
                     style="max-width: 180px;">
            @else
                <span class="text-muted">Tidak ada foto</span>
            @endif
        </div>
        <div class="col-md-8">
            <div class="mb-2"><strong>Nama:</strong> {{ $siswa->nama }}</div>
            <div class="mb-2"><strong>NIS:</strong> {{ $siswa->nis }}</div>
            <div class="mb-2"><strong>Gender:</strong> {{ $siswa->gender == 'L' ? 'Laki-Laki' : 'Perempuan' }}</div>
            <div class="mb-2"><strong>Email:</strong> {{ $siswa->email }}</div>
            <div class="mb-2"><strong>Kontak:</strong> {{ $siswa->kontak }}</div>
            <div class="mb-2"><strong>Alamat:</strong> {{ $siswa->alamat }}</div>
            <div class="mb-2">
                <strong>Status Lapor PKL:</strong>
                @if($siswa->status_lapor_pkl == 'Belum Lapor')
                    <span class="badge bg-danger">Belum Lapor</span>
                @elseif($siswa->status_lapor_pkl == 'Sudah Lapor')
                    <span class="badge bg-success">Sudah Lapor</span>
                @else
                    <span class="badge bg-secondary">-</span>
                @endif
            </div>
        </div>
    </div>
</div>

<a href="{{ route('siswas.index') }}" class="btn btn-outline-success mt-3">⬅ Kembali</a>
@endsection
