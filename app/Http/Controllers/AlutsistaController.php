<?php

namespace App\Http\Controllers;

use App\Models\Alutsista; 
use App\Models\Unit; // <--- WAJIB TAMBAHKAN INI
use Illuminate\Http\Request;

class AlutsistaController extends Controller
{
    public function index(Request $request)
    {
        // Gunakan with('unit') agar data kategori terangkut sekaligus (Eager Loading)
        $query = Alutsista::with('unit');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('alt_nama', 'like', "%{$search}%")
                  ->orWhere('alt_nomor', 'like', "%{$search}%")
                  ->orWhere('alt_pemegang', 'like', "%{$search}%");
            });
        }

        $alutsistas = $query->latest()->paginate(8)->withQueryString();

        return view('alutsista.index', compact('alutsistas'));
    }

    public function create()
    {
        // Ambil semua data kategori dari tabel tbl_units untuk dropdown
        $units = Unit::all(); 
        return view('alutsista.create', compact('units')); 
    }

    public function store(Request $request)
    {
        $request->validate([
            'unit_id' => 'required|exists:tbl_units,id_unit', // Pastikan ID Unit ada di DB
            'alt_nomor' => 'required',
            'alt_nama' => 'required',
            'alt_pemegang' => 'required',
        ]);

        Alutsista::create([
            'unit_id' => $request->unit_id, // Simpan kategori unitnya
            'alt_nomor' => $request->alt_nomor,
            'alt_nama' => $request->alt_nama,
            'alt_pemegang' => $request->alt_pemegang,
            'alt_hp' => $request->alt_hp,
            'alt_posisi' => $request->alt_posisi,
            'alt_keterangan' => $request->alt_keterangan,
        ]);

        return redirect()->route('alutsista.index')->with('success', 'Data Alutsista berhasil disimpan!');
    }

    public function edit($id)
    {
        $alutsista = Alutsista::where('alt_id', $id)->firstOrFail();
        // Ambil semua data kategori untuk dropdown saat edit
        $units = Unit::all(); 
        return view('alutsista.edit', compact('alutsista', 'units'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'unit_id' => 'required|exists:tbl_units,id_unit',
            'alt_nomor' => 'required',
            'alt_nama'  => 'required',
        ]);

        $alutsista = Alutsista::where('alt_id', $id)->firstOrFail();
        
        // Update termasuk unit_id-nya
        $alutsista->update($request->all());

        return redirect()->route('alutsista.index')->with('success', 'Unit Berhasil Diperbarui!');
    }

    public function destroy($id)
    {
        $alutsista = Alutsista::where('alt_id', $id)->firstOrFail();
        $alutsista->delete();

        return redirect()->route('alutsista.index')->with('success', 'Data Alutsista Berhasil Dihapus!');
    }
}