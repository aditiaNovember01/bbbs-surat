<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Surat;
use App\Models\User;
use App\Models\TemplateSurat;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman dashboard admin.
     */
    public function index()
    {
        // Ambil data statistik
        $totalSurat = Surat::count();
        $suratHariIni = Surat::whereDate('created_at', today())->count();
        $totalPengguna = User::count();
        $totalTemplate = TemplateSurat::count();
        
        // Ambil surat terbaru
        $suratTerbaru = Surat::with('pengguna')->latest()->take(5)->get();
        
        // Ambil statistik surat per bulan (tahun ini)
        $statistikBulanan = Surat::selectRaw('MONTH(created_at) as bulan, COUNT(*) as total')
            ->whereYear('created_at', date('Y'))
            ->groupBy('bulan')
            ->pluck('total', 'bulan')
            ->toArray();
        
        // Isi data kosong dengan 0
        $dataBulanan = [];
        for ($i = 1; $i <= 12; $i++) {
            $dataBulanan[] = $statistikBulanan[$i] ?? 0;
        }

        return view('admin.dashboard', compact(
            'totalSurat',
            'suratHariIni', 
            'totalPengguna',
            'totalTemplate',
            'suratTerbaru',
            'dataBulanan'
        ));
    }
}
