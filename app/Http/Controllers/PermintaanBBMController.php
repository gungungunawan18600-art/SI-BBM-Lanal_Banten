<?php    

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Artisan;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class PermintaanBBMController extends Controller
{
    protected $viewPath = 'Permintaan';
    protected $fonnteToken = "NudcczUVrdtW1iv9PprU"; 

    /**
     * 1. DASHBOARD ADMIN
     */
    public function index()
    {
        $permintaan = DB::table('tbl_permintaan_bbm')
            ->leftJoin('tbl_alutsista', 'tbl_permintaan_bbm.alt_id', '=', 'tbl_alutsista.alt_id')
            ->select('tbl_permintaan_bbm.*', 'tbl_alutsista.alt_nama', 'tbl_alutsista.alt_nomor')
            ->orderBy('tbl_permintaan_bbm.id_permintaan', 'desc')
            ->paginate(5); 

        $operators = DB::table('tbl_operators')->get(); 
        $stokData = DB::table('tbl_stok_bbm')->get();

        if (request()->ajax()) {
            return view('Permintaan._list', compact('permintaan', 'operators'))->render();
        }

        return view('Permintaan.index', compact('permintaan', 'operators', 'stokData'));
    }

    /**
     * 2. HALAMAN INPUT MANUAL (ADMIN)
     */
    public function create()
    {
        $bbm = DB::table('tbl_bbm')->get();
        $alutsista = DB::table('tbl_alutsista')->orderBy('alt_nomor', 'asc')->get();
        return view('Permintaan.create', compact('alutsista', 'bbm'));
    }

    /**
     * 3. HALAMAN MOBILE SCANNER (PUBLIC)
     */
    public function publicScanner()
    {
        $bbm = DB::table('tbl_bbm')->get();
        $alutsista = DB::table('tbl_alutsista')->orderBy('alt_nomor', 'asc')->get();
        $riwayat = DB::table('tbl_permintaan_bbm')
            ->leftJoin('tbl_alutsista', 'tbl_permintaan_bbm.alt_id', '=', 'tbl_alutsista.alt_id')
            ->select('tbl_permintaan_bbm.*', 'tbl_alutsista.alt_nama', 'tbl_alutsista.alt_nomor')
            ->orderBy('tbl_permintaan_bbm.id_permintaan', 'desc')
            ->paginate(3); 

        return view('Permintaan.scan', compact('alutsista', 'riwayat', 'bbm'));
    }

    /**
     * 4. RIWAYAT PEMAKAIAN
     */
    public function indexPemakaian()
    {
        $pemakaian = DB::table('tbl_pemakaian_bbm')
            ->join('tbl_permintaan_bbm', 'tbl_pemakaian_bbm.id_permintaan', '=', 'tbl_permintaan_bbm.id_permintaan')
            ->leftJoin('tbl_alutsista', 'tbl_permintaan_bbm.alt_id', '=', 'tbl_alutsista.alt_id')
            ->select(
                'tbl_pemakaian_bbm.*', 
                'tbl_alutsista.alt_nomor as nomor_lambung_dinas', 
                'tbl_alutsista.alt_nama as nama_unit_dinas',
                'tbl_permintaan_bbm.alt_nomor_manual as plat_manual',
                'tbl_permintaan_bbm.kegiatan as tujuan'
            )
            ->orderBy('tbl_pemakaian_bbm.waktu', 'desc')
            ->paginate(5);

        return view('Pemakaian.index', compact('pemakaian'));
    }

    /**
     * 5. PROSES SUBMIT (MOBILE & MANUAL)
     */
    public function store(Request $request)
    {
        return $this->publicSubmit($request);
    }

    public function publicSubmit(Request $request) 
    { 
        // 1. Validasi Input ketat (Mendukung file jepretan foto bukti)
        $request->validate([
            'kegiatan'          => 'required', 
            'jenis_bbm'         => 'required',
            'nama_peminta'      => 'required', 
            'jumlah_permintaan' => 'required|numeric',
            'foto_bukti'        => 'required|image|mimes:jpeg,png,jpg|max:4096' // Batas aman kamera HP up to 4MB
        ]); 

        // 2. Ambil data secara pasti dari request
        $nama   = $request->nama_peminta; 
        $volume = $request->jumlah_permintaan; 
        $alt_id = ($request->alt_id == 'manual' || !$request->alt_id) ? null : $request->alt_id;

        // --- LOGIKA VALIDASI KAPASITAS TANGKI ---
        if ($alt_id) {
            $unit = DB::table('tbl_alutsista')->where('alt_id', $alt_id)->first();
            
            if ($unit && isset($unit->kapasitas) && $unit->kapasitas > 0) {
                if ($volume > $unit->kapasitas) {
                    return back()
                        ->withInput()
                        ->with('error', "🚨 DITOLAK! Kapasitas tangki unit ini hanya {$unit->kapasitas} Liter.");
                }
            }
        }

        // 3. Generate Nomor Permintaan Otomatis
        $today = date('Ymd'); 
        $lastEntry = DB::table('tbl_permintaan_bbm')
            ->where('nomor_permintaan', 'like', "BBM-$today-%")
            ->orderBy('id_permintaan', 'desc')
            ->first(); 

        $lastNumber      = $lastEntry ? (int) substr($lastEntry->nomor_permintaan, -4) : 0; 
        $formattedNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT); 
        $nomorPermintaan = "BBM-$today-$formattedNumber"; 

        // --- 4. PROSES UPLOAD FILE FISIK FOTO ---
        $namaFileFoto = null;
        if ($request->hasFile('foto_bukti')) {
            $file = $request->file('foto_bukti');
            
            // Format penamaan file militer rapi dan aman tracking
            $namaFileFoto = 'KM_' . date('Ymd_His') . '_' . rand(100, 999) . '.' . $file->getClientOriginalExtension();
            
            // Simpan gambar asli ke folder public/uploads/foto_bukti
            $file->move(public_path('uploads/foto_bukti'), $namaFileFoto);
        }

        // 5. Eksekusi Simpan ke Database
        DB::table('tbl_permintaan_bbm')->insert([ 
            'nomor_permintaan'   => $nomorPermintaan, 
            'user_id'            => auth()->id() ?? 1, 
            'nama_peminta'       => strtoupper($nama), 
            'alt_id'             => $alt_id, 
            'alt_nomor_manual'   => strtoupper($request->alt_nomor_manual), 
            'alt_jenis_manual'   => strtoupper($request->jenis_unit_manual ?? $request->alt_jenis_manual), 
            'kegiatan'           => strtoupper($request->kegiatan), 
            'jenis_bbm'          => strtoupper(trim($request->jenis_bbm)), 
            'jumlah_permintaan'  => $volume, 
            'status'             => 'PENDING',
            'foto_bukti'         => $namaFileFoto, // <-- Catatan string nama gambar masuk database
            'tanggal_penggunaan' => $request->tanggal_penggunaan ?? now(),
            'tanggal_permintaan' => now(), 
            'created_at'         => now()
        ]); 

        Artisan::call('view:clear');
        
        // 6. Cek Jalur Kembalian Halaman
        if(\Auth::check()) { 
            return redirect()->route('permintaan-bbm.index')->with('success', "Permintaan Berhasil: $nomorPermintaan"); 
        }

        return redirect('/scan-bbm?t=' . time())->with('success', "Permintaan Terkirim! No: $nomorPermintaan"); 
    }

    /**
     * 6. UPDATE STATUS (DARI DASHBOARD)
     */
    public function updateStatus(Request $request, $id)
    {
        $status = strtolower($request->status);
        $data = DB::table('tbl_permintaan_bbm')->where('id_permintaan', $id)->first();

        if ($status == 'disetujui') {
            try {
                DB::transaction(function () use ($request, $id, $data) {
                    $searchBBM = strtoupper(trim($data->jenis_bbm));
                    $stok = DB::table('tbl_stok_bbm')->where(DB::raw('UPPER(TRIM(jenis_bbm))'), $searchBBM)->lockForUpdate()->first();
                    
                    if (!$stok) throw new \Exception("Komoditas [$searchBBM] tidak ada di stok!");
                    
                    $jumlahApprove = $request->jumlah_disetujui ?? $data->jumlah_permintaan;
                    if ($stok->stock_akhir < $jumlahApprove) throw new \Exception("Stok tidak cukup!");

                    $nomor_wa_jaga = preg_replace('/[^0-9]/', '', $request->nomor_operator ?? '');

                    DB::table('tbl_permintaan_bbm')->where('id_permintaan', $id)->update([
                        'status' => 'DISETUJUI',
                        'operator_wa' => $nomor_wa_jaga,
                        'jumlah_permintaan' => $jumlahApprove,
                        'alasan_penolakan' => null, 
                        'updated_at' => now()
                    ]);

                    DB::table('tbl_stok_bbm')->where('id_stok', $stok->id_stok)->decrement('stock_akhir', $jumlahApprove);

                    DB::table('tbl_pemakaian_bbm')->insert([
                        'id_permintaan' => $id,
                        'waktu'         => now(),
                        'jenis_bbm'     => $stok->jenis_bbm,
                        'volume'        => $jumlahApprove,
                        'kegiatan'      => $data->kegiatan,
                        'nama_peminta'  => $data->nama_peminta,
                        'created_at'    => now()
                    ]);

                    if ($nomor_wa_jaga) {
                        $this->kirimNotifKeOperator($data, $nomor_wa_jaga, $jumlahApprove);
                    }
                });

                return redirect()->back()->with('success', 'BERHASIL DISETUJUI!');
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'GAGAL: ' . $e->getMessage());
            }
        } else {
            // LOGIKA TOLAK
            DB::table('tbl_permintaan_bbm')->where('id_permintaan', $id)->update([
                'status' => 'DITOLAK', 
                'alasan_penolakan' => strtoupper($request->alasan), 
                'updated_at' => now()
            ]);
            return redirect()->back()->with('error', 'PERMINTAAN DITOLAK!');
        }
    }

    /**
     * 7. UPDATE (SIMPAN EDIT)
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_peminta' => 'required',
            'jumlah_permintaan' => 'required|numeric',
            'kegiatan' => 'required'
        ]);

        try {
            DB::transaction(function () use ($request, $id) {
                $dataLama = DB::table('tbl_permintaan_bbm')->where('id_permintaan', $id)->first();
                $statusBaru = strtoupper($request->status);
                $jumlahBaru = $request->jumlah_permintaan;
                $jenisBBM = strtoupper(trim($request->jenis_bbm));

                if (strtoupper($dataLama->status) == 'PENDING' && $statusBaru == 'DISETUJUI') {
                    $stok = DB::table('tbl_stok_bbm')->where(DB::raw('UPPER(TRIM(jenis_bbm))'), $jenisBBM)->lockForUpdate()->first();
                    if (!$stok) throw new \Exception("Jenis BBM [$jenisBBM] tidak ada di Stok!");
                    if ($stok->stock_akhir < $jumlahBaru) throw new \Exception("Stok tidak cukup!");

                    DB::table('tbl_stok_bbm')->where('id_stok', $stok->id_stok)->decrement('stock_akhir', $jumlahBaru);

                    DB::table('tbl_pemakaian_bbm')->insert([
                        'id_permintaan' => $id,
                        'waktu'         => now(),
                        'jenis_bbm'     => $jenisBBM,
                        'volume'        => $jumlahBaru,
                        'kegiatan'      => strtoupper($request->kegiatan),
                        'nama_peminta'  => strtoupper($request->nama_peminta),
                        'created_at'    => now()
                    ]);
                }

                DB::table('tbl_permintaan_bbm')->where('id_permintaan', $id)->update([
                    'nama_peminta'      => strtoupper($request->nama_peminta),
                    'alt_id'            => ($request->alt_id == 'manual' || !$request->alt_id) ? null : $request->alt_id,
                    'alt_nomor_manual'  => strtoupper($request->alt_nomor_manual),
                    'jenis_bbm'         => $jenisBBM,
                    'jumlah_permintaan' => $jumlahBaru,
                    'kegiatan'          => strtoupper($request->kegiatan),
                    'status'            => $statusBaru,
                    'operator_wa'       => $request->nomor_operator,
                    'alasan_penolakan'  => ($statusBaru == 'DITOLAK') ? strtoupper($request->alasan_penolakan) : null,
                    'updated_at'        => now()
                ]);
            });

            return redirect()->route('permintaan-bbm.index')->with('success', 'Data Berhasil Diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    /**
     * 8. HAPUS PERMINTAAN
     */
    public function destroy($id) 
    { 
        DB::table('tbl_permintaan_bbm')->where('id_permintaan', $id)->delete();
        return back()->with('success', 'DATA DIHAPUS!');
    }

    /**
     * 9. HAPUS PEMAKAIAN (RIWAYAT)
     */
    public function destroyPemakaian($id)
    {
        DB::table('tbl_pemakaian_bbm')->where('id_pemakaian', $id)->delete();
        return back()->with('success', 'RIWAYAT PEMAKAIAN DIHAPUS!');
    }

    public function edit($id)
    {
        $permintaan = DB::table('tbl_permintaan_bbm')->where('id_permintaan', $id)->first();
        $operators = DB::table('tbl_operators')->get();
        $alutsista = DB::table('tbl_alutsista')->get();
        $bbm = DB::table('tbl_bbm')->get();
        return view('Permintaan.edit', compact('permintaan', 'alutsista', 'operators', 'bbm'));
    }

    private function kirimNotifKeOperator($data, $nomor_wa, $jumlahBaru)
    {
        $pesan = "⚓ *LANAL BANTEN*\n🆔 No: " . $data->nomor_permintaan . "\n⛽ BBM: " . strtoupper($data->jenis_bbm) . "\n💧 *VOL: " . $jumlahBaru . " L*";
        try {
            Http::withHeaders(['Authorization' => $this->fonnteToken])->post('https://api.fonnte.com/send', ['target' => $nomor_wa, 'message' => $pesan]);
        } catch (\Exception $e) {
            Log::error("WA Notif Error: " . $e->getMessage());
        }
    }

    public function cekNotifBaru()
    {
        $jumlah = DB::table('tbl_permintaan_bbm')
                    ->where('status', 'PENDING')
                    ->count();

        return response()->json([
            'ada_baru' => $jumlah > 0,
            'jumlah'  => $jumlah
        ]);
    }
}