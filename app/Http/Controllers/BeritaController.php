<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;
use App\Services\BeritaService;


class BeritaController extends Controller
{
    protected $beritaService;

    public function __construct(BeritaService $beritaService)
    {
        $this->beritaService = $beritaService;
    }

    public function index()
    {
        // ambil berita terbaru 1
        $featured = $this->beritaService->getLatestBerita(1)->first();

        //  others 3 sisa
        $others = $this->beritaService->getLatestBerita(100)->skip(1)->take(99);



        return view('news', [
            'featured' => $featured,
            'others' => $others,
            'title' => 'Daftar Berita',
            'lang' => 'id'
        ]);
    }

    public function show($id)
    {
        $berita = $this->beritaService->getBeritaById($id);
        $beritaAll = $this->beritaService->getLatestBerita(3);

        return view('isiberita', [
            'berita' => $berita,
            'beritaAll' => $beritaAll,
        ]);
    }
}
