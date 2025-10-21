<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use App\Services\KategoriService;
use App\Services\ProdukService;
use Illuminate\Support\Facades\App;

class ProdukController extends Controller
{
    protected $produkService;
    protected $kategoriService;
    public function __construct(ProdukService $produkService, KategoriService $kategoriService)
    {
        $this->produkService = $produkService;
        $this->kategoriService = $kategoriService;

    }

    public function index()
    {
        $produk = $this->produkService->getAllProduk();

        $lang = App::getLocale();
        $kategori = $this->kategoriService->getAllKategori($lang);

        return view('product', [
            'kategori' => $kategori,
            'produk'   => $produk,
            'title'    => 'Daftar Produk',
            'lang'     => 'id',
        ]);
    }

    public function show($id) {

        $data = $this->produkService->getProdukById($id);
        $produk = $this->produkService->getLatestProduk(4);
        // dd($data->kategori[0]->translations[0]->nama);

        return view ('product-detail', [
            'produk' => $data,
            'produkTerbaru' => $produk,
            'title'    => 'Detail Produk',
        ]);

    }
}
