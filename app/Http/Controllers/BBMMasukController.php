<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;

class BBMMasukController extends Controller
{
    public function index(Request $request)
    {
        $stok = DB::table('tbl_stok_bbm')->get();
        
        // Memulai query builder untuk transaksi
        $query = DB::table('tbl_transaksi_bbm_masuk');

        // Logika Pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nomor_sp3m', 'like', "%{$search}%")
                  ->orWhere('DO', 'like', "%{$search}%")
                  ->orWhere('jenis_bbm', 'like', "%{$search}%");
            });
        }

        // Paginasi dengan mempertahankan query pencarian
        $transaksi_masuk = $query->orderBy('tanggal_masuk', 'desc')
                                 ->orderBy('created_at', 'desc')
                                 ->paginate(4)
                                 ->withQueryString(); 

        return view('BBMMasuk.index', compact('stok', 'transaksi_masuk'));
    }

    public function create()
    {
        $bbm = DB::table('tbl_bbm')->get();
        return view('BBMMasuk.create', compact('bbm'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_bbm'     => 'required',
            'jumlah_masuk'  => 'required|numeric|min:0.1',
            'tanggal_masuk' => 'required|date',
            'nomor_sp3m'    => 'required',
            'DO'            => 'required',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $jenisBBM = strtoupper(trim($request->jenis_bbm));

                DB::table('tbl_transaksi_bbm_masuk')->insert([
                    'jenis_bbm'     => $jenisBBM,
                    'jumlah_masuk'  => $request->jumlah_masuk,
                    'tanggal_masuk' => $request->tanggal_masuk,
                    'nomor_sp3m'    => strtoupper($request->nomor_sp3m),
                    'DO'            => strtoupper($request->DO),
                    'keterangan'    => $request->keterangan,
                    'created_at'    => now(),
                ]);

                $cekStok = DB::table('tbl_stok_bbm')->where('jenis_bbm', $jenisBBM)->first();

                if ($cekStok) {
                    DB::table('tbl_stok_bbm')->where('jenis_bbm', $jenisBBM)->update([
                        'stock_akhir'  => $cekStok->stock_akhir + $request->jumlah_masuk,
                        'bbm_masuk'    => $cekStok->bbm_masuk + $request->jumlah_masuk,
                        'last_updated' => now()
                    ]);
                } else {
                    DB::table('tbl_stok_bbm')->insert([
                        'jenis_bbm'    => $jenisBBM,
                        'stock_akhir'  => $request->jumlah_masuk,
                        'bbm_masuk'    => $request->jumlah_masuk,
                        'bbm_keluar'   => 0,
                        'last_updated' => now()
                    ]);
                }
            });

            Artisan::call('view:clear');
            return redirect()->route('bbm-masuk.index')->with('success', 'BBM Masuk Berhasil Disimpan!');

        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal Simpan: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $data = DB::table('tbl_transaksi_bbm_masuk')->where('id', $id)->lockForUpdate()->first();
                
                if ($data) {
                    $stok = DB::table('tbl_stok_bbm')->where('jenis_bbm', $data->jenis_bbm)->first();
                    
                    if ($stok && $stok->stock_akhir < $data->jumlah_masuk) {
                        throw new \Exception("Stok tidak mencukupi untuk penghapusan transaksi ini!");
                    }

                    if ($stok) {
                        DB::table('tbl_stok_bbm')->where('jenis_bbm', $data->jenis_bbm)->update([
                            'stock_akhir' => $stok->stock_akhir - $data->jumlah_masuk,
                            'bbm_masuk'   => $stok->bbm_masuk - $data->jumlah_masuk
                        ]);
                    }
                    
                    DB::table('tbl_transaksi_bbm_masuk')->where('id', $id)->delete();
                }
            });
            
            return redirect()->route('bbm-masuk.index')->with('success', 'Data Transaksi Dihapus dan Stok Telah Disesuaikan!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}