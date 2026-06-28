<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OperatorController extends Controller
{
    public function index()
    {
        // Pakai paginate(10) supaya navigasi angka muncul
        $operators = DB::table('tbl_operators')
            ->orderBy('created_at', 'desc')
            ->paginate(10); 

        return view('Operator.Index', compact('operators'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_operator' => 'required',
            'nomor_wa' => 'required'
        ]);

        DB::table('tbl_operators')->insert([
            'nama_operator' => $request->nama_operator,
            'nomor_wa' => $request->nomor_wa,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return back()->with('success', 'Operator baru berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        DB::table('tbl_operators')->where('id', $id)->delete();
        return back()->with('success', 'Operator berhasil dihapus!');
    }

    public function edit($id)
{
    $operator = DB::table('tbl_operators')->where('id', $id)->first();
    return view('Operator.edit', compact('operator'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'nama_operator' => 'required',
        'nomor_wa' => 'required'
    ]);

    DB::table('tbl_operators')->where('id', $id)->update([
        'nama_operator' => $request->nama_operator,
        'nomor_wa' => $request->nomor_wa,
        'updated_at' => now()
    ]);

    return redirect()->route('operator-spbu.index')->with('success', 'Data operator berhasil diperbarui!');
}   
}