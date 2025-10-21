<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTransaksiRequest;
use App\Services\TransaksiService;
use App\Http\Resources\TransaksiResource;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    protected $TransaksiService;

    public function __construct(TransaksiService $TransaksiService)
    {
        $this->TransaksiService = $TransaksiService;
    }

    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $transaksiCollection = $this->TransaksiService->getAllTransaksi();

        // Format harga untuk semua transaksi
        $transaksiCollection = $transaksiCollection->map(function ($transaksi) {
            $totalHarga = $transaksi->total_harga ?? ($transaksi->harga * $transaksi->jumlah);
            $transaksi->formatted_total_harga = 'Rp ' . number_format($totalHarga, 0, ',', '.');
            return $transaksi;
        });

        // Filter berdasarkan search jika ada
        if (!empty($search)) {
            $transaksiCollection = $transaksiCollection->filter(function ($transaksi) use ($search) {
                $searchTerm = strtolower($search);

                // Search di Order ID
                $orderId = strtolower('TRX-' . str_pad($transaksi->id, 6, '0', STR_PAD_LEFT));

                // Search di nama customer
                $customerName = strtolower($transaksi->user->nama ?? '');

                // Search di email customer
                $customerEmail = strtolower($transaksi->user->email ?? '');

                // Search di nama produk
                $produkNama = strtolower($transaksi->produk->translations->where('bahasa', 'id')->first()->nama ?? '');

                // Search di status
                $status = strtolower($transaksi->status ?? '');

                // Search di no HP
                $noHp = strtolower($transaksi->no_hp ?? '');

                // ✅ Search di total harga - berbagai format
                $totalHarga = $transaksi->total_harga ?? ($transaksi->harga * $transaksi->jumlah);

                // Format pencarian harga dalam berbagai bentuk:
                // 1. Angka murni (contoh: 150000)
                $rawPrice = strtolower((string)$totalHarga);

                // 2. Format dengan titik sebagai pemisah ribuan (contoh: 150.000)
                $formattedPriceDot = strtolower(number_format($totalHarga, 0, ',', '.'));

                // 3. Format dengan koma sebagai pemisah ribuan (contoh: 150,000)
                $formattedPriceComma = strtolower(number_format($totalHarga, 0, '.', ','));

                // 4. Format rupiah lengkap (contoh: Rp 150.000 atau rp150000)
                $rupiahFormatDot = strtolower('rp ' . number_format($totalHarga, 0, ',', '.'));
                $rupiahFormatNospace = strtolower('rp' . number_format($totalHarga, 0, ',', '.'));
                $rupiahRawNospace = strtolower('rp' . $totalHarga);

                // 5. Format mata uang Indonesia (contoh: Rp150.000,00)
                $currencyFormat = strtolower(number_format($totalHarga, 2, ',', '.'));
                $rupiahCurrencyFormat = strtolower('rp ' . number_format($totalHarga, 2, ',', '.'));

                // 6. Pencarian parsial untuk angka (contoh: user search "150" untuk menemukan 150000)
                $partialNumbers = [];
                $priceString = (string)$totalHarga;
                for ($i = 3; $i <= strlen($priceString); $i++) {
                    $partialNumbers[] = substr($priceString, 0, $i);
                }

                // Check if search term matches any price format
                $priceMatches = str_contains($rawPrice, $searchTerm) ||
                    str_contains($formattedPriceDot, $searchTerm) ||
                    str_contains($formattedPriceComma, $searchTerm) ||
                    str_contains($rupiahFormatDot, $searchTerm) ||
                    str_contains($rupiahFormatNospace, $searchTerm) ||
                    str_contains($rupiahRawNospace, $searchTerm) ||
                    str_contains($currencyFormat, $searchTerm) ||
                    str_contains($rupiahCurrencyFormat, $searchTerm);

                // Check partial number matches
                foreach ($partialNumbers as $partial) {
                    if (str_contains(strtolower($partial), $searchTerm)) {
                        $priceMatches = true;
                        break;
                    }
                }

                //  Pencarian range harga dengan operator
                $rangeMatches = false;

                // Pencarian dengan operator > (contoh: >100000 atau >100k)
                if (preg_match('/^>\s*(\d+)([k|rb|ribu]?)$/i', $searchTerm, $matches)) {
                    $searchAmount = $this->parseAmount($matches[1], $matches[2] ?? '');
                    $rangeMatches = $totalHarga > $searchAmount;
                }

                // Pencarian dengan operator < (contoh: <500000 atau <500k)
                else if (preg_match('/^<\s*(\d+)([k|rb|ribu]?)$/i', $searchTerm, $matches)) {
                    $searchAmount = $this->parseAmount($matches[1], $matches[2] ?? '');
                    $rangeMatches = $totalHarga < $searchAmount;
                }

                // Pencarian dengan operator >= (contoh: >=100000)
                else if (preg_match('/^>=\s*(\d+)([k|rb|ribu]?)$/i', $searchTerm, $matches)) {
                    $searchAmount = $this->parseAmount($matches[1], $matches[2] ?? '');
                    $rangeMatches = $totalHarga >= $searchAmount;
                }

                // Pencarian dengan operator <= (contoh: <=500000)
                else if (preg_match('/^<=\s*(\d+)([k|rb|ribu]?)$/i', $searchTerm, $matches)) {
                    $searchAmount = $this->parseAmount($matches[1], $matches[2] ?? '');
                    $rangeMatches = $totalHarga <= $searchAmount;
                }

                // Pencarian range (contoh: 100000-500000 atau 100k-500k)
                else if (preg_match('/^(\d+)([k|rb|ribu]?)\s*-\s*(\d+)([k|rb|ribu]?)$/i', $searchTerm, $matches)) {
                    $minAmount = $this->parseAmount($matches[1], $matches[2] ?? '');
                    $maxAmount = $this->parseAmount($matches[3], $matches[4] ?? '');
                    $rangeMatches = $totalHarga >= $minAmount && $totalHarga <= $maxAmount;
                }

                return str_contains($orderId, $searchTerm) ||
                    str_contains($customerName, $searchTerm) ||
                    str_contains($customerEmail, $searchTerm) ||
                    str_contains($produkNama, $searchTerm) ||
                    str_contains($status, $searchTerm) ||
                    str_contains($noHp, $searchTerm) ||
                    $priceMatches ||
                    $rangeMatches;
            })->values();
        }

        // Jika request AJAX, return JSON
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'data' => $transaksiCollection,
                'count' => count($transaksiCollection),
                'search' => $search
            ]);
        }

        return view('admin.transaksi.index', [
            'transactions' => $transaksiCollection,
            'title' => 'Daftar Transaksi',
            'lang' => 'id'
        ]);
    }

    public function show($id, Request $request)
    {
        try {
            $lang = $request->get('lang', 'id'); // default 'id'
            $Transaksi = $this->TransaksiService->getTransaksiById($id, $lang);

            if (!$Transaksi) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Transaksi tidak ditemukan'
                ], 404);
            }
            return response()->json([
                'status' => 'success',
                'data' => new TransaksiResource($Transaksi)
            ]);
        } catch (\Exception $e) {
            error_log($e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update status transaksi menjadi lunas
     */
    public function updateStatusLunas($id)
    {
        try {
            $updatedTransaksi = $this->TransaksiService->updateLunasStatus($id);

            if (!$updatedTransaksi) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Transaksi tidak ditemukan'
                ], 404);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Status transaksi berhasil diubah menjadi lunas',
                'data' => $updatedTransaksi
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal mengubah status transaksi: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update status transaksi menjadi canceled
     */
    public function updateStatusCancel($id)
    {
        try {
            $updatedTransaksi = $this->TransaksiService->updateCancelStatus($id);

            if (!$updatedTransaksi) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Transaksi tidak ditemukan'
                ], 404);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Status transaksi berhasil diubah menjadi dibatalkan',
                'data' => $updatedTransaksi
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal mengubah status transaksi: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Parse amount with suffix (k, rb, ribu) to actual number
     */
    private function parseAmount($number, $suffix = '')
    {
        $amount = (float)$number;
        $suffix = strtolower($suffix);

        if (in_array($suffix, ['k', 'rb', 'ribu'])) {
            $amount *= 1000;
        }

        return $amount;
    }
}
