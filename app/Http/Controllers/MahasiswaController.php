<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use app\Models\Mahasiswa;

class MahasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
        public function index()
        {
            return view('mahasiswa.index');
        }

        public function getData() 
    {
        $mahasiswas = Mahasiswa::latest()->get(); // Mengambil data dari Models secara DSC [cite: 482]
        return response()->json(['data' => $mahasiswas]); // Hasil dibuat data JSON [cite: 483]
    }
 

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([// sesuaikan nama kolom yang mau diisi [cite: 488]
            'nama' => 'required', 
            'nim' => 'required|unique:mahasiswas',
            'prodi' => 'required',
        ]);
        
        Mahasiswa::create($request->all()); // menghubugnkan ke Models [cite: 492]
        
        return response()->json(['message' => 'Data berhasil disimpan']);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $mahasiswa = Mahasiswa::find($id); // Mencocokkan ID masukan dengan Model [cite: 496, 497]
        return response()->json($mahasiswa); // Respons JSON [cite: 499]
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([ // sesuaikan nama kolom yang mau diedit [cite: 502]
            'nama' => 'required', 
            'nim' => 'required|unique:mahasiswas,nim,'.$id,  // Abaikan ID saat cek unik
            'prodi' => 'required', 
        ]);
        
        Mahasiswa::find($id)->update($request->all()); // menghubugnkan ke Models [cite: 507, 508]
        
        return response()->json(['message' => 'Data berhasil diperbarui']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Mahasiswa::destroy($id); // Fungsi Hapus by Id dari DB [cite: 512]
        return response()->json(['message' => 'Data berhasil dihapus']);
    }
}
