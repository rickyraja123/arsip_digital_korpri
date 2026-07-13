<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\Pasien;
use App\Models\PoliAnak;
use App\Models\PoliGigi;
use App\Models\PoliKia;
use App\Models\Activity;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->bulan;
        $tahun = $request->tahun;

        // =========================
        // TOTAL PASIEN
        // =========================
        $totalPasien = Pasien::when($bulan, function ($q) use ($bulan) {
        $q->whereMonth('tanggal_kunjungan', $bulan);
        })
        ->when($tahun, function ($q) use ($tahun) {
            $q->whereYear('tanggal_kunjungan', $tahun);
        })
        ->count();

        $pasienLaki = Pasien::where('jenis_kelamin', 'L')
            ->when($bulan, fn($q) => $q->whereMonth('tanggal_kunjungan', $bulan))
            ->when($tahun, fn($q) => $q->whereYear('tanggal_kunjungan', $tahun))
            ->count();

        $pasienPerempuan = Pasien::where('jenis_kelamin', 'P')
            ->when($bulan, fn($q) => $q->whereMonth('tanggal_kunjungan', $bulan))
            ->when($tahun, fn($q) => $q->whereYear('tanggal_kunjungan', $tahun))
            ->count();


        // =========================
        // LABEL BULAN
        // =========================
        $bulanLabels = [
            'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
            'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
        ];


        // =========================
        // POLI ANAK
        // =========================
        $poliAnak = PoliAnak::select(
                DB::raw('MONTH(tanggal_kunjungan) as bulan'),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('bulan')
            ->pluck('total', 'bulan');

        $jumlahPoliAnak = [];

        for ($i = 1; $i <= 12; $i++) {
            $jumlahPoliAnak[] = $poliAnak[$i] ?? 0;
        }


        // =========================
        // POLI GIGI
        // =========================
        $poliGigi = PoliGigi::select(
                DB::raw('MONTH(tanggal_kunjungan) as bulan'),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('bulan')
            ->pluck('total', 'bulan');

        $jumlahPoliGigi = [];

        for ($i = 1; $i <= 12; $i++) {
            $jumlahPoliGigi[] = $poliGigi[$i] ?? 0;
        }


        // =========================
        // POLI KIA
        // =========================
        $poliKia = PoliKia::select(
                DB::raw('MONTH(tanggal_kunjungan) as bulan'),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('bulan')
            ->pluck('total', 'bulan');

        $jumlahPoliKia = [];

        for ($i = 1; $i <= 12; $i++) {
            $jumlahPoliKia[] = $poliKia[$i] ?? 0;
        }


        // =========================
        // AKTIVITAS TERBARU
        // =========================
        $activities = Activity::latest()
            ->take(10)
            ->get();


        // =========================
        // TOTAL SETIAP POLI
        // =========================
        $totalPoliAnak = PoliAnak::count();
        $totalPoliGigi = PoliGigi::count();
        $totalPoliKia  = PoliKia::count();


        // =========================
        // RETURN VIEW
        // =========================
        return view('auth.dashboard', compact(
            'totalPasien',
            'pasienLaki',
            'pasienPerempuan',
            'bulanLabels',
            'jumlahPoliAnak',
            'jumlahPoliGigi',
            'jumlahPoliKia',
            'totalPoliAnak',
            'totalPoliGigi',
            'totalPoliKia',
            'activities'
        ));
    }
}