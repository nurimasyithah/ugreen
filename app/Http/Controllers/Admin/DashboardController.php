<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ProdukService;
use App\Services\TransaksiService;
use App\Services\BeritaService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    protected $produkService;
    protected $transaksiService;
    protected $beritaService;

    public function __construct(
        ProdukService $produkService,
        TransaksiService $transaksiService,
        BeritaService $beritaService
    ) {
        $this->produkService = $produkService;
        $this->transaksiService = $transaksiService;
        $this->beritaService = $beritaService;
    }

    public function index(Request $request)
    {    
        $total_transaksi = $this->transaksiService->getAllTransaksi();
        $total_transaksi_hitung = $total_transaksi->count();

        $total_produk = $this->produkService->getAllProduk();
        $total_produk_hitung = $total_produk->count();

        $total_berita = $this->beritaService->getAllBerita();
        $total_berita_hitung = $total_berita->count();

        $recent_transaksi = $this->transaksiService->getAllTransaksi();
        $recent_berita = $this->beritaService->getLatestBerita(5);

        return view('admin.dashboard', [
            'total_transaksi' => $total_transaksi_hitung,
            'total_produk' => $total_produk_hitung,
            'total_berita' => $total_berita_hitung,
            'recent_transaksi' => $recent_transaksi->take(5),
            'recent_berita' => $recent_berita
        ]);

    }
}
