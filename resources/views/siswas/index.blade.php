@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-success">📊 Laporan PKL Siswa</h2>
    <a href="{{ route('siswas.create') }}" class="btn btn-success px-4">+ Tambah Siswa</a>
</div>

<div class="card p-3 shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle text-center mb-0">
            <thead class="table-success">
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Nama</th>
                    <th>NIS</th>
                    <th>Gender</th>
                    <th>Email</th>
                    <th>Kontak</th>
                    <th>Status Lapor PKL</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($siswas as $siswa)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        @if($siswa->foto)
                            <img src="{{ asset('storage/' . $siswa->foto) }}" 
                                 alt="Foto {{ $siswa->nama }}" 
                                 width="50" height="50" 
                                 class="rounded-circle border">
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>{{ $siswa->nama }}</td>
                    <td>{{ $siswa->nis }}</td>
                    <td>{{ $siswa->gender == 'L' ? 'Laki-Laki' : 'Perempuan' }}</td>
                    <td>{{ $siswa->email }}</td>
                    <td>{{ $siswa->kontak }}</td>
                    <td>
                        @if($siswa->status_lapor_pkl == 'Belum Lapor')
                            <span class="badge bg-danger">Belum Lapor</span>
                        @elseif($siswa->status_lapor_pkl == 'Sudah Lapor')
                            <span class="badge bg-success">Sudah Lapor</span>
                        @else
                            <span class="badge bg-secondary">-</span>
                        @endif
                    </td>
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
                    <td colspan="9" class="text-center text-muted">Belum ada data siswa</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
