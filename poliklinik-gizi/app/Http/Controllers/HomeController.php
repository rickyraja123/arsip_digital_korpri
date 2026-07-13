<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Halaman Home
     */
    public function index()
    {
        $hospital = [
            'nama'     => 'Puskesmas Korpri Kubu Raya',
            'alamat'   => 'Jl. Korpri',
            'telepon'  => '(021)12345678'
        ];

        return view('home', compact('hospital'));
    }

    /**
     * Halaman Layanan
     */
    public function layanan()
    {
        $about = "Pelayanan Puskesmas Korpri Kubu Raya.";

        $layanan = [
            [
                'judul'      => 'Poli Anak',
                'deskripsi'  => 'layanan kesehatan yang ditujukan untuk pemeriksaan, pemantauan, dan penanganan masalah kesehatan pada anak',
                'img'        => '/images/polianak.jpg',
                'route'      => 'layanan.konsultasi_gizi'
            ],
            [
                'judul'      => 'Poli Gigi',
                'deskripsi'  => 'layanan kesehatan yang berfokus pada pemeriksaan, perawatan, dan penanganan berbagai masalah kesehatan gigi dan mulut.',
                'img'        => '/images/poligigi.jpg',
                'route'      => 'layanan.pemantauan_pertumbuhan'
            ],
            [
                'judul'      => 'Poli KIA',
                'deskripsi'  => 'Melayani kesehatan yang berfokus pada pemantauan dan penanganan kesehatan ibu hamil, ibu menyusui, serta anak..',
                'img'        => '/images/polikiaJPG.JPG',
                'route'      => 'layanan.edukasi_gizi'
            ],
        ];

        return view('layanan', compact('about', 'layanan'));
    }

    /**
     * Detail Konsultasi Gizi
     */
    public function konsultasiGizi()
    {
        return view('layanan.konsultasi_gizi');
    }

    /**
     * Detail Pemantauan Pertumbuhan
     */
    public function pemantauanPertumbuhan()
    {
        return view('layanan.pemantauan_pertumbuhan');
    }

    /**
     * Detail Edukasi Gizi
     */
    public function edukasiGizi()
    {
        return view('layanan.edukasi_gizi');
    }

    /**
     * Detail Diet Terapi
     */
    public function dietTerapi()
    {
        return view('layanan.diet_terapi');
    }

    /**
     * Halaman Tentang Kami
     */
    public function tentangKami()
    {
        return view('tentangkami');
    }
}