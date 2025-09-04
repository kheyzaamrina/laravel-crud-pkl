<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $siswas = Siswa::all();
        return view('siswas.index', compact('siswas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('siswas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    // STORE
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nis' => 'required|unique:siswas',
            'gender' => 'required|in:L,P',
            'alamat' => 'required',
            'kontak' => 'required',
            'email' => 'required|email|unique:siswas',
            'status_lapor_pkl' => 'required|in:Sudah Lapor,Belum Lapor',
            'foto' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $data = $request->only(['nama','nis','gender','alamat','kontak','email','status_lapor_pkl']);


        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('fotos', 'public');
        }

        Siswa::create($data);

        return redirect()->route('siswas.index')->with('success', 'Data siswa berhasil ditambahkan!');
    }


    /**
     * Display the specified resource.
     */
    public function show(Siswa $siswa)
    {
        return view('siswas.show', compact('siswa'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Siswa $siswa)
    {
        return view('siswas.edit', compact('siswa'));
    }

    /**
     * Update the specified resource in storage.
     */
    // UPDATE
    public function update(Request $request, Siswa $siswa)
    {
        $request->validate([
            'nama' => 'required',
            'nis' => 'required|unique:siswas,nis,' . ($siswa->id ?? 'NULL'),
            'gender' => 'required',
            'alamat' => 'required',
            'kontak' => 'required',
            'email' => 'required|email|unique:siswas,email,' . ($siswa->id ?? 'NULL'),
            'status_lapor_pkl' => 'required|in:Sudah Lapor,Belum Lapor',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);


        $data = $request->only(['nama','nis','gender','alamat','kontak','email','status_lapor_pkl']);

        if ($request->hasFile('foto')) {
            // hapus foto lama jika ada
            if ($siswa->foto && Storage::disk('public')->exists($siswa->foto)) {
                Storage::disk('public')->delete($siswa->foto);
            }
            $data['foto'] = $request->file('foto')->store('fotos', 'public');
        }

        $siswa->update($data);

        return redirect()->route('siswas.index')->with('success', 'Data siswa berhasil diperbarui!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Siswa $siswa)
    {
        // hapus foto juga jika ada
        if ($siswa->foto && Storage::disk('public')->exists($siswa->foto)) {
            Storage::disk('public')->delete($siswa->foto);
        }

        $siswa->delete();
        return redirect()->route('siswas.index')->with('success', 'Data siswa berhasil dihapus!');
    }
}
