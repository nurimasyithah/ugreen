<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function partner()
    {
        // Contoh data partner (bisa nanti diganti dari DB)
        $partners = [
            [
                'name' => 'PT Nilam Nusantara',
                'logo' => '/images/partners/nilam-nusantara.png',
                'site' => 'https://contoh.com',
                'desc' => 'Produsen minyak nilam dengan jaringan distribusi nasional.'
            ],
            [
                'name' => 'Aceh Aroma Co.',
                'logo' => '/images/partners/aceh-aroma.png',
                'site' => 'https://contoh.com',
                'desc' => 'Eksportir komoditas atsiri ke pasar Asia & Eropa.'
            ],
            [
                'name' => 'GreenLeaf Labs',
                'logo' => '/images/partners/greenleaf.png',
                'site' => 'https://contoh.com',
                'desc' => 'R&D dan kontrol kualitas untuk produk essential oil.'
            ],
            [
                'name' => 'LogiFast',
                'logo' => '/images/partners/logifast.png',
                'site' => 'https://contoh.com',
                'desc' => 'Mitra logistik dan pergudangan terintegrasi.'
            ],
        ];

        return view('partner.index', compact('partners'));
    }
}
