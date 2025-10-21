<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\TransaksiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    protected $transaksiService;

    public function __construct(TransaksiService $transaksiService)
    {
        $this->transaksiService = $transaksiService;
    }

    public function create(Request $request)
    {
        try {
            $validated = $request->validate([
                'produk_id' => 'required|exists:produk,id',
                'jumlah' => 'required|integer|min:1',
                'harga' => 'required|numeric|min:0'
            ]);

            // Jika user login, ambil user_id
            $user = Auth::check() ? Auth::user() : null;

            $transaksiData = [
                'user_id' => $user->id,
                'produk_id' => $validated['produk_id'],
                'jumlah' => $validated['jumlah'],
                'harga' => $validated['harga'],
                'status' => 'pending',
                'no_hp' => $user->no_hp ?? null,
            ];

            $transaksi = $this->transaksiService->create($transaksiData);

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil dibuat',
                'transaksi_id' => $transaksi->id
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat transaksi: ' . $e->getMessage()
            ], 500);
        }
    }

    public function index()
    {
        $transaksi = $this->transaksiService->getAllTransaksi();
        return view('admin.transaksi.index', compact('transaksi'));
    }

    public function show($id)
    {
        $transaksi = $this->transaksiService->getTransaksiById($id);
        return view('admin.transaksi.show', compact('transaksi'));
    }

    public function updateStatus(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'status' => 'required|in:pending,confirmed,shipped,delivered,cancelled'
            ]);

            $this->transaksiService->update($id, $validated);

            return response()->json([
                'success' => true,
                'message' => 'Status transaksi berhasil diupdate'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal update status: ' . $e->getMessage()
            ], 500);
        }
    }
}
