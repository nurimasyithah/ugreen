<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\BeritaService;
use App\Services\ProdukService;

class BerandaController extends Controller
{

    public function index()
{
    // Gunakan service untuk konsistensi
        $beritaService = app(BeritaService::class);
        $produkService = app(ProdukService::class);

        $berita = $beritaService->getLatestBerita(2);
        $produk = $produkService->getLatestProduk(3);

    return view('berandas', [
        'berita' => $berita,
        'produk' => $produk,
        'title' => 'Daftar Berita',
        'lang' => 'id'
    ]);
}
}
