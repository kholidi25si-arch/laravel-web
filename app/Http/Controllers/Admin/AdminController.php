<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
        $hari = $hariList[now('Asia/Jakarta')->dayOfWeekIso - 1];

        $data['hari'] = $hari;

        // 4 kartu angka
        $data['totalPasien'] = DB::table('pasien_hewan')->count();
        $data['dokterAktif'] = DB::table('dokter')->where('status', 'Aktif')->count();
        $data['layananTersedia'] = DB::table('layanan_klinik')->where('status', 'Tersedia')->count();
        $data['testimoniTampil'] = DB::table('testimoni')->where('status', 'Tampil')->count();

        // Jadwal praktik hari ini
        $data['jadwalHariIni'] = DB::table('jadwal_praktik')
            ->join('dokter', 'jadwal_praktik.dokter_id', '=', 'dokter.dokter_id')
            ->where('jadwal_praktik.hari', $hari)
            ->where('jadwal_praktik.status', 'Aktif')
            ->where('dokter.status', 'Aktif')
            ->orderBy('jam_mulai')
            ->select('dokter.nama_dokter', 'dokter.spesialisasi', 'jam_mulai', 'jam_selesai')
            ->get();

        // 5 pasien terbaru
        $data['pasienTerbaru'] = DB::table('pasien_hewan')->orderByDesc('pasien_id')->limit(5)->get();

        return view('Admin.DashboardAdmin', $data);
    }
}
