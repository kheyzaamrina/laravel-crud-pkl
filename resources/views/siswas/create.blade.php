@extends('layouts.app')

@section('content')
<div class="card p-4 shadow-sm border-0">
    <h2 class="fw-bold mb-4 text-success">➕ Tambah Siswa</h2>

    <form action="{{ route('siswas.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="fw-semibold">Nama</label>
                <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="fw-semibold">NIS</label>
                <input type="text" name="nis" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="fw-semibold">Gender</label>
                <select name="gender" class="form-select" required>
                    <option value="L">Laki-Laki</option>
                    <option value="P">Perempuan</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="fw-semibold">Kontak</label>
                <input type="text" name="kontak" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="fw-semibold">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            {{-- Status Lapor PKL --}}
            <div class="col-md-6 mb-3">
                <label class="fw-semibold">Status Lapor PKL</label>
                <select name="status_lapor_pkl" class="form-select" required>
                    <option value="Belum Lapor" {{ old('status_lapor_pkl') == 'Belum Lapor' ? 'selected' : '' }}>Belum Lapor</option>
                    <option value="Sudah Lapor" {{ old('status_lapor_pkl') == 'Sudah Lapor' ? 'selected' : '' }}>Sudah Lapor</option>
                </select>
            </div>

            <div class="col-12 mb-3">
                <label class="fw-semibold">Alamat</label>
                <textarea name="alamat" class="form-control" rows="2" required></textarea>
            </div>

            {{-- Upload Foto --}}
            <div class="col-12 mb-3">
                <label class="fw-semibold">Foto Diri</label>
                <input type="file" name="foto" class="form-control" accept="image/*" onchange="previewImage(event)">
                <small class="text-muted">Format: JPG, JPEG, PNG | Max 2MB</small>
                <div class="mt-2">
                    <img id="preview" src="#" alt="Preview Foto" class="img-thumbnail" style="display:none; max-width:150px;">
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-success px-4">Simpan</button>
        <a href="{{ route('siswas.index') }}" class="btn btn-secondary px-4">Batal</a>
    </form>
</div>

<script>
function previewImage(event) {
    let reader = new FileReader();
    reader.onload = function(){
        let output = document.getElementById('preview');
        output.src = reader.result;
        output.style.display = 'block';
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>
@endsection
