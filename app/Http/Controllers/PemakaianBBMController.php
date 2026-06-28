<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PemakaianBBM;
use Illuminate\Support\Facades\DB;

class PemakaianBBMController extends Controller
{
    public function index(Request $request)
    {
        $query = PemakaianBBM::leftJoin('tbl_permintaan_bbm', 'tbl_pemakaian_bbm.id_permintaan', '=', 'tbl_permintaan_bbm.id_permintaan')
            ->leftJoin('tbl_alutsista', 'tbl_permintaan_bbm.alt_id', '=', 'tbl_alutsista.alt_id')
            ->select(
                'tbl_pemakaian_bbm.*',
                'tbl_alutsista.alt_nama as nama_unit_dinas', 
                'tbl_alutsista.alt_nomor as nomor_lambung_dinas', 
                'tbl_permintaan_bbm.alt_nomor_manual as plat_manual',
                'tbl_pemakaian_bbm.kegiatan as kegiatan', 
                DB::raw('COALESCE(tbl_permintaan_bbm.nama_peminta, tbl_pemakaian_bbm.nama_peminta) as nama_peminta')
            );

        // LOGIKA PENCARIAN
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('tbl_pemakaian_bbm.nama_peminta', 'like', "%{$search}%")
                  ->orWhere('tbl_alutsista.alt_nama', 'like', "%{$search}%")
                  ->orWhere('tbl_pemakaian_bbm.kegiatan', 'like', "%{$search}%")
                  ->orWhere('tbl_alutsista.alt_nomor', 'like', "%{$search}%");
            });
        }

        $pemakaian = $query->orderBy('tbl_pemakaian_bbm.waktu', 'desc')
                           ->paginate(10)
                           ->withQueryString();

        return view('Pemakaian.index', compact('pemakaian'));
    }

    public function destroy($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $data = PemakaianBBM::where('id_pemakaian', $id)->first();
                
                if ($data) {
                    $stok = DB::table('tbl_stok_bbm')->where('jenis_bbm', $data->jenis_bbm)->first();

                    if ($stok) {
                        DB::table('tbl_stok_bbm')
                            ->where('id_stok', $stok->id_stok)
                            ->update([
                                'stock_akhir' => $stok->stock_akhir + $data->volume,
                                'bbm_keluar'  => $stok->bbm_keluar - $data->volume
                            ]);
                    }
                    $data->delete();
                }
            });

            return redirect()->back()->with('success', 'RECORD BERHASIL DIHAPUS & STOK DIKEMBALIKAN!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'GAGAL HAPUS: ' . $e->getMessage());
        }
    }
}