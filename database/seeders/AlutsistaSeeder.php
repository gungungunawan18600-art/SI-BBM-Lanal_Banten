<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AlutsistaSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan tabel kosong sebelum di-seed (opsional tapi aman)
        DB::table('tbl_alutsista')->insert([
            [
                'alt_nama'       => 'HONDA MEGA PRO',
                'alt_nomor'      => 'AL 1106 III',
                'alt_pemegang'   => 'SATMA LANAL BANTEN',
                'alt_hp'         => '081234567890',
                'alt_posisi'     => 'LANAL BANTEN',
                'alt_keterangan' => 'RANDIS SATMA'
            ],
            [
                'alt_nama'       => 'SUZUKI BANDIT',
                'alt_nomor'      => 'AL 1184 III',
                'alt_pemegang'   => 'CARAKA DANLANAL',
                'alt_hp'         => '081298765432',
                'alt_posisi'     => 'KEDIAMAN KOMANDAN',
                'alt_keterangan' => 'RANDIS JABATAN'
            ],
            [
                'alt_nama'       => 'KAWASAKI KLX',
                'alt_nomor'      => 'AL 1162 III',
                'alt_pemegang'   => 'POSAL',
                'alt_hp'         => '081355667788',
                'alt_posisi'     => 'POSAL MERAK',
                'alt_keterangan' => 'PATROLI RUTIN'
            ],
            [
                'alt_nama'       => 'KAWASAKI KLX',
                'alt_nomor'      => 'AL 1163 III',
                'alt_pemegang'   => 'POSMAT',
                'alt_hp'         => '081355667788',
                'alt_posisi'     => 'POSMAT MERAK',
                'alt_keterangan' => 'PATROLI RUTIN'
            ],
            [
                'alt_nama'       => 'KAWASAKI KLX',
                'alt_nomor'      => 'AL 1164 III',
                'alt_pemegang'   => 'POSAL KARANGANTU',
                'alt_hp'         => '081355667788',
                'alt_posisi'     => 'POSAL KARANGANTU',
                'alt_keterangan' => 'PATROLI RUTIN'
            ],
            [
                'alt_nama'       => 'KAWASAKI KLX',
                'alt_nomor'      => 'AL 1165 III',
                'alt_pemegang'   => 'POSAL PULAU PANJANG',
                'alt_hp'         => '081355667788',
                'alt_posisi'     => 'POSAL PULAU PANJANG',
                'alt_keterangan' => 'PATROLI RUTIN'
            ],
            [
                'alt_nama'       => 'KAWASAKI KLX',
                'alt_nomor'      => 'AL 1166 III',
                'alt_pemegang'   => 'MINLOG',
                'alt_hp'         => '081355667788',
                'alt_posisi'     => 'LANAL BANTEN',
                'alt_keterangan' => 'PATROLI RUTIN'
            ],
            [
                'alt_nama'       => 'KAWASAKI KLX',
                'alt_nomor'      => 'AL 1167 III',
                'alt_pemegang'   => 'POTMAR',
                'alt_hp'         => '081355667788',
                'alt_posisi'     => 'LANAL BANTEN',
                'alt_keterangan' => 'PATROLI RUTIN'
            ],
            [
                'alt_nama'       => 'KAWASAKI KLX',
                'alt_nomor'      => 'AL 1168 III',
                'alt_pemegang'   => 'SATKOM',
                'alt_hp'         => '081355667788',
                'alt_posisi'     => 'LANAL BANTEN',
                'alt_keterangan' => 'PATROLI RUTIN'
            ],
            [
                'alt_nama'       => 'KAWASAKI KLX',
                'alt_nomor'      => 'AL 1169 III',
                'alt_pemegang'   => 'POSMAT',
                'alt_hp'         => '081355667788',
                'alt_posisi'     => 'POSMAT',
                'alt_keterangan' => 'PATROLI RUTIN'
            ],
            [
                'alt_nama'       => 'KAWASAKI KLX',
                'alt_nomor'      => 'AL 1170 III',
                'alt_pemegang'   => 'SINTEL',
                'alt_hp'         => '081355667788',
                'alt_posisi'     => 'LANAL BANTEN',
                'alt_keterangan' => 'PATROLI RUTIN'
            ],
            [
                'alt_nama'       => 'KAWASAKI KLX',
                'alt_nomor'      => 'AL 1171 III',
                'alt_pemegang'   => 'FASLAN',
                'alt_hp'         => '081355667788',
                'alt_posisi'     => 'LANAL BANTEN',
                'alt_keterangan' => 'PATROLI RUTIN'
            ],
            [
                'alt_nama'       => 'YAMAHA N-MAX',
                'alt_nomor'      => 'AL 1174 III',
                'alt_pemegang'   => 'KAL TAMPOSO',
                'alt_hp'         => '081355667788',
                'alt_posisi'     => 'LANAL BANTEN',
                'alt_keterangan' => 'PATROLI RUTIN'
            ],
             [
                'alt_nama'       => 'YAMAHA N-MAX',
                'alt_nomor'      => 'AL 1175 III',
                'alt_pemegang'   => 'SATBEK',
                'alt_hp'         => '081355667788',
                'alt_posisi'     => 'LANAL BANTEN',
                'alt_keterangan' => 'PATROLI RUTIN'
            ],
            [
                'alt_nama'       => 'YAMAHA N-MAX',
                'alt_nomor'      => 'AL 1176 III',
                'alt_pemegang'   => 'KESETARIAT',
                'alt_hp'         => '081355667788',
                'alt_posisi'     => 'LANAL BANTEN',
                'alt_keterangan' => 'PATROLI RUTIN'
            ],
            [
                'alt_nama'       => 'YAMAHA N-MAX',
                'alt_nomor'      => 'AL 1177 III',
                'alt_pemegang'   => 'AKUN',
                'alt_hp'         => '081355667788',
                'alt_posisi'     => 'LANAL BANTEN',
                'alt_keterangan' => 'PATROLI RUTIN'
            ],
            [
                'alt_nama'       => 'YAMAHA N-MAX',
                'alt_nomor'      => 'AL 1178 III',
                'alt_pemegang'   => 'POMAL',
                'alt_hp'         => '081355667788',
                'alt_posisi'     => 'POMAL LANAL BANTEN',
                'alt_keterangan' => 'PATROLI RUTIN'
            ],
            [
                'alt_nama'       => 'YAMAHA KLX',
                'alt_nomor'      => 'AL 1225 III',
                'alt_pemegang'   => 'POSAL KRONJO',
                'alt_hp'         => '081355667788',
                'alt_posisi'     => 'POSAL KRONJO',
                'alt_keterangan' => 'PATROLI RUTIN'
            ],
            [
                'alt_nama'       => 'YAMAHA KLX',
                'alt_nomor'      => 'AL 1226 III',
                'alt_pemegang'   => 'SATMA',
                'alt_hp'         => '081355667788',
                'alt_posisi'     => 'LANAL BANTEN',
                'alt_keterangan' => 'PATROLI RUTIN'
            ],
            [
                'alt_nama'       => 'YAMAHA KLX',
                'alt_nomor'      => 'AL 1227 III',
                'alt_pemegang'   => 'POSAL SUMUR',
                'alt_hp'         => '081355667788',
                'alt_posisi'     => 'POSAL SUMUR',
                'alt_keterangan' => 'PATROLI RUTIN'
            ],
            [
                'alt_nama'       => 'YAMAHA KLX',
                'alt_nomor'      => 'AL 1228 III',
                'alt_pemegang'   => 'POSAL BINUANGEUN',
                'alt_hp'         => '081355667788',
                'alt_posisi'     => 'POSAL BINUANGEUN',
                'alt_keterangan' => 'PATROLI RUTIN'
            ],
            [
                'alt_nama'       => 'YAMAHA KLX',
                'alt_nomor'      => 'AL 1229 III',
                'alt_pemegang'   => 'POSAL PULAU SANGIANG',
                'alt_hp'         => '081355667788',
                'alt_posisi'     => 'POSAL SANGIANG',
                'alt_keterangan' => 'PATROLI RUTIN'
            ],
            [
                'alt_nama'       => 'YAMAHA KLX',
                'alt_nomor'      => 'AL 1230 III',
                'alt_pemegang'   => 'POSAL PULAU PANJANG',
                'alt_hp'         => '081355667788',
                'alt_posisi'     => 'POSAL PANJANG',
                'alt_keterangan' => 'PATROLI RUTIN'
            ],
            [
                'alt_nama'       => 'YAMAHA KLX',
                'alt_nomor'      => 'AL 1231 III',
                'alt_pemegang'   => 'POSAL KARANGANTU',
                'alt_hp'         => '081355667788',
                'alt_posisi'     => 'POSAL KARANGANTU',
                'alt_keterangan' => 'PATROLI RUTIN'
            ],
            [
                'alt_nama'       => 'HONDA CRF',
                'alt_nomor'      => 'AL 1232 III',
                'alt_pemegang'   => 'SINTEL',
                'alt_hp'         => '081355667788',
                'alt_posisi'     => 'LANAL BANTEN',
                'alt_keterangan' => 'PATROLI RUTIN'
            ],
            [
                'alt_nama'       => 'HONDA CRF',
                'alt_nomor'      => 'AL 1233 III',
                'alt_pemegang'   => 'DANLANAL',
                'alt_hp'         => '081355667788',
                'alt_posisi'     => 'KEDIAMAN DANLANAL',
                'alt_keterangan' => 'PATROLI RUTIN'
            ],
            [
                'alt_nama'       => 'SUZUKI GRAND VITARA',
                'alt_nomor'      => 'AL 4063 III',
                'alt_pemegang'   => 'PALAKSA',
                'alt_hp'         => '081355667788',
                'alt_posisi'     => 'LANAL BANTEN',
                'alt_keterangan' => 'RANDIS OPERASIONAL PALAKSA'
            ],
            [
                'alt_nama'       => 'DAIHATSU TERIOS',
                'alt_nomor'      => 'AL 4076 III',
                'alt_pemegang'   => 'DANDEN POMAL',
                'alt_hp'         => '081355667788',
                'alt_posisi'     => 'DENPOMAL LANAL BANTEN',
                'alt_keterangan' => 'RANDIS OPERASIONAL DANDEN POMAL'
            ],
            [
                'alt_nama'       => 'MITSUBISHI PAJERO SPORT',
                'alt_nomor'      => 'AL 4018 III',
                'alt_pemegang'   => 'DANLANAL BANTEN',
                'alt_hp'         => '081355667788',
                'alt_posisi'     => 'RUMDIS DANLANAL BANTEN',
                'alt_keterangan' => 'RANDIS OPERASIONAL KOMANDAN LANAL BANTEN'
            ],
            [
                'alt_nama'       => 'MITSUBISHI FE349',
                'alt_nomor'      => 'AL 8077 III',
                'alt_pemegang'   => 'SATANG LANAL BANTEN',
                'alt_hp'         => '081355667788',
                'alt_posisi'     => 'LANAL BANTEN',
                'alt_keterangan' => 'RANDIS OPERASIONAL LANAL BANTEN'
            ],
            [
                'alt_nama'       => 'ISUZU NKR 71',
                'alt_nomor'      => 'AL 8084 III',
                'alt_pemegang'   => 'SATANG LANAL BANTEN',
                'alt_hp'         => '081355667788',
                'alt_posisi'     => 'LANAL BANTEN',
                'alt_keterangan' => 'RANDIS OPERASIONAL LANAL BANTEN'
            ],
            [
                'alt_nama'       => 'MITSUBISHI FE84G BC',
                'alt_nomor'      => 'AL 7056 III',
                'alt_pemegang'   => 'SATANG LANAL BANTEN',
                'alt_hp'         => '081355667788',
                'alt_posisi'     => 'LANAL BANTEN',
                'alt_keterangan' => 'RANDIS OPERASIONAL LANAL BANTEN'
            ],
            [
                'alt_nama'       => 'ISUZU NQR71C/C',
                'alt_nomor'      => 'AL 7078 III',
                'alt_pemegang'   => 'SATANG LANAL BANTEN',
                'alt_hp'         => '081355667788',
                'alt_posisi'     => 'LANAL BANTEN',
                'alt_keterangan' => 'RANDIS OPERASIONAL LANAL BANTEN'
            ],
            [
                'alt_nama'       => 'TOYOTA HI-ACE',
                'alt_nomor'      => 'AL 6131 III',
                'alt_pemegang'   => 'SATANG LANAL BANTEN',
                'alt_hp'         => '081355667788',
                'alt_posisi'     => 'LANAL BANTEN',
                'alt_keterangan' => 'RANDIS OPERASIONAL LANAL BANTEN VIP'
            ],
            [
                'alt_nama'       => 'TOYOTA AVANZA VELOZ',
                'alt_nomor'      => 'AL 6099 III',
                'alt_pemegang'   => 'PEN LANAL BANTEN',
                'alt_hp'         => '081355667788',
                'alt_posisi'     => 'LANAL BANTEN',
                'alt_keterangan' => 'RANDIS OPERASIONAL LANAL BANTEN'
            ],
            [
                'alt_nama'       => 'TOYOTA AVANZA VELOZ',
                'alt_nomor'      => 'AL 6100 III',
                'alt_pemegang'   => 'DANSATMA',
                'alt_hp'         => '081355667788',
                'alt_posisi'     => 'LANAL BANTEN',
                'alt_keterangan' => 'RANDIS OPERASIONAL LANAL BANTEN'
            ],
            [
                'alt_nama'       => 'TOYOTA AVANZA VELOZ',
                'alt_nomor'      => 'AL 6101 III',
                'alt_pemegang'   => 'DANKAL ANYER',
                'alt_hp'         => '081355667788',
                'alt_posisi'     => 'LANAL BANTEN',
                'alt_keterangan' => 'RANDIS OPERASIONAL LANAL BANTEN'
            ],
            [
                'alt_nama'       => 'TOYOTA AVANZA VELOZ',
                'alt_nomor'      => 'AL 6102 III',
                'alt_pemegang'   => 'PASMINLOG',
                'alt_hp'         => '081355667788',
                'alt_posisi'     => 'LANAL BANTEN',
                'alt_keterangan' => 'RANDIS OPERASIONAL LANAL BANTEN'
            ],
            [
                'alt_nama'       => 'DAIHATSU NEW XENIA',
                'alt_nomor'      => 'AL 6109 III',
                'alt_pemegang'   => 'SATANG LANAL BANTEN',
                'alt_hp'         => '081355667788',
                'alt_posisi'     => 'LANAL BANTEN',
                'alt_keterangan' => 'RANDIS OPERASIONAL LANAL BANTEN JALASENASTRI'
            ],
            [
                'alt_nama'       => 'TOYOTA AVANZA VELOZ',
                'alt_nomor'      => 'AL 6124 III',
                'alt_pemegang'   => 'KA AKUN',
                'alt_hp'         => '081355667788',
                'alt_posisi'     => 'LANAL BANTEN',
                'alt_keterangan' => 'RANDIS OPERASIONAL LANAL BANTEN'
            ],
            [
                'alt_nama'       => 'TOYOTA AVANZA VELOZ',
                'alt_nomor'      => 'AL 6125 III',
                'alt_pemegang'   => 'PASOPS',
                'alt_hp'         => '081355667788',
                'alt_posisi'     => 'LANAL BANTEN',
                'alt_keterangan' => 'RANDIS OPERASIONAL LANAL BANTEN'
            ],
            [
                'alt_nama'       => 'TOYOTA AVANZA VELOZ',
                'alt_nomor'      => 'AL 6107 III',
                'alt_pemegang'   => 'PASPOTMAR',
                'alt_hp'         => '081355667788',
                'alt_posisi'     => 'LANAL BANTEN',
                'alt_keterangan' => 'RANDIS OPERASIONAL LANAL BANTEN'
            ],
            [
                'alt_nama'       => 'TOYOTA RUSH',
                'alt_nomor'      => 'AL 6116 III',
                'alt_pemegang'   => 'PASINTEL',
                'alt_hp'         => '081355667788',
                'alt_posisi'     => 'LANAL BANTEN',
                'alt_keterangan' => 'RANDIS OPERASIONAL LANAL BANTEN'
            ],
            [
                'alt_nama'       => 'ISUZU NPS 75 H',
                'alt_nomor'      => 'AL 9141 III',
                'alt_pemegang'   => 'SATANG LANAL BANTEN',
                'alt_hp'         => '081355667788',
                'alt_posisi'     => 'LANAL BANTEN',
                'alt_keterangan' => 'RANDIS OPERASIONAL LANAL BANTEN'
            ],
            [
                'alt_nama'       => 'ISUZU AMBULANCE',
                'alt_nomor'      => 'AL 9158 III',
                'alt_pemegang'   => 'BALAI PENGOBATAN',
                'alt_hp'         => '081122334455',
                'alt_posisi'     => 'BP LANAL BANTEN',
                'alt_keterangan' => 'UNIT EVAKUASI MEDIS'
            ],
            [
                'alt_nama'       => 'ISUZU NKR71E',
                'alt_nomor'      => 'AL 9107 III',
                'alt_pemegang'   => 'SATANG LANAL BANTEN',
                'alt_hp'         => '081311223344',
                'alt_posisi'     => 'LANAL BANTEN',
                'alt_keterangan' => 'ANGKUTAN AIR TAWAR'
            ],
            [
                'alt_nama'       => 'DAIHATSU GRAND MAX',
                'alt_nomor'      => 'AL 9151 III',
                'alt_pemegang'   => 'SATANG LANAL BANTEN',
                'alt_hp'         => '081311223344',
                'alt_posisi'     => 'LANAL BANTEN',
                'alt_keterangan' => 'KENDARAAN OPERASIONAL LANAL BANTEN'
            ],
            [
                'alt_nama'       => 'YAMAHA XJ 900P',
                'alt_nomor'      => 'AL 9106 III',
                'alt_pemegang'   => 'POMAL LANAL BANTEN',
                'alt_hp'         => '081311223344',
                'alt_posisi'     => 'DENPOMAL LANAL BANTEN',
                'alt_keterangan' => 'KENDARAAN PATWAL LANAL BANTEN'
            ],
            [
                'alt_nama'       => 'YAMAHA 200CC',
                'alt_nomor'      => 'AL 9126 III',
                'alt_pemegang'   => 'POMAL LANAL BANTEN',
                'alt_hp'         => '081311223344',
                'alt_posisi'     => 'DENPOMAL LANAL BANTEN',
                'alt_keterangan' => 'KENDARAAN PATWAL LANAL BANTEN'
            ],
            [
                'alt_nama'       => 'DAIHATSU TERIOS',
                'alt_nomor'      => 'AL 9131 III',
                'alt_pemegang'   => 'POMAL LANAL BANTEN',
                'alt_hp'         => '081311223344',
                'alt_posisi'     => 'DENPOMAL LANAL BANTEN',
                'alt_keterangan' => 'KENDARAAN PATWAL LANAL BANTEN'
            ],
             [
                'alt_nama'       => 'TOYOTA FORTUNER',
                'alt_nomor'      => 'AL 4074 III',
                'alt_pemegang'   => 'POMAL LANAL BANTEN',
                'alt_hp'         => '081311223344',
                'alt_posisi'     => 'DENPOMAL LANAL BANTEN',
                'alt_keterangan' => 'KENDARAAN PATWAL LANAL BANTEN'
            ]
        ]);
    }
}