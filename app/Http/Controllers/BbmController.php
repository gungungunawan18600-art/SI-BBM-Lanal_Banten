<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BbmController extends Controller
{
    /**
     * Fungsi 1: GET API untuk Stok BBM
     * Menampilkan daftar stok yang tersedia di tangki pendam.
     */
    public function getStockBBM()
    {
        // Mengambil data stok dari tabel 'bbm'
        $stok = DB::table('bbm')
            ->select('id_bbm', 'nama_bbm', 'stok_saat_ini')
            ->get();

        return response()->json($stok);
    }

    /**
     * Fungsi 2: POST API untuk Mencatat Pengambilan BBM
     * Digunakan oleh sistem scanner atau form emergency.
     */
    public function storePengambilan(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'id_alutsista' => 'required|integer',
            'id_bbm' => 'required|integer|exists:bbm,id_bbm',
            'jumlah_liter' => 'required|numeric|min:0.01',
        ]);

        $id_bbm = $request->id_bbm;
        $jumlah_liter = $request->jumlah_liter;

        // --- Mulai Transaksi Database Aman ---
        DB::beginTransaction();
        
        try {
            // 2. Cek Stok dan Kunci Baris (FOR UPDATE)
            // Ini memastikan data tidak selisih jika 2 kapal scan barengan
            $stok_row = DB::table('bbm')
                ->where('id_bbm', $id_bbm)
                ->lockForUpdate()
                ->first();
            
            if (!$stok_row) {
                throw new \Exception("Data BBM tidak ditemukan!");
            }

            // 3. Validasi Kecukupan Stok (Agar tidak Minus)
            if ($jumlah_liter > $stok_row->stok_saat_ini) {
                DB::rollBack();
                return response()->json([
                    'status' => 'error', 
                    'message' => "Stok {$stok_row->nama_bbm} tidak mencukupi! Sisa: " . number_format($stok_row->stok_saat_ini, 2) . ' L'
                ], 400);
            }

            // 4. Catat Transaksi ke Tabel Pengambilan
            DB::table('pengambilan_bbm')->insert([
                'tanggal_waktu' => now(),
                'id_alutsista'  => $request->id_alutsista,
                'id_bbm'        => $id_bbm,
                'jumlah_liter'  => $jumlah_liter,
                'created_at'    => now(),
                'updated_at'    => now()
            ]);

            // 5. Kurangi Stok BBM di Tabel Induk
            DB::table('bbm')
                ->where('id_bbm', $id_bbm)
                ->decrement('stok_saat_ini', $jumlah_liter);

            DB::commit();

            return response()->json([
                'status' => 'success', 
                'message' => "Pengambilan {$stok_row->nama_bbm} berhasil dicatat."
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error', 
                'message' => 'Kesalahan Sistem: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Fungsi 3: GET API Riwayat Pengambilan
     * Menampilkan data siapa saja yang sudah ambil BBM.
     */
    public function getRiwayat()
    {
        $riwayat = DB::table('pengambilan_bbm')
            ->join('alutsista', 'pengambilan_bbm.id_alutsista', '=', 'alutsista.id_alutsista')
            ->join('bbm', 'pengambilan_bbm.id_bbm', '=', 'bbm.id_bbm')
            ->select(
                'pengambilan_bbm.*', 
                'alutsista.nama_alutsista', 
                'bbm.nama_bbm'
            )
            ->orderBy('tanggal_waktu', 'desc')
            ->get();

        return response()->json($riwayat);
    } 
}