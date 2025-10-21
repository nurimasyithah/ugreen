<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Resources\KategoriResource;
use App\Services\KategoriService;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    protected $KategoriService;

    public function __construct(KategoriService $KategoriService)
    {
        $this->KategoriService = $KategoriService;
    }

    public function index(Request $request)
    {
        try {
            $lang = $request->get('lang');
            $Kategoris = $this->KategoriService->getAllKategori($lang);
            
            return response()->json([
                'status' => 'success',
                'data' => KategoriResource::collection($Kategoris)->map(function ($kategori) use ($lang) {
                    return new KategoriResource($kategori->resource, $lang);
                })
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function show($id, Request $request)
    {
        try {
            $lang = $request->get('lang');
            $Kategori = $this->KategoriService->getKategoriById($id, $lang);

            if (!$Kategori) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Kategori tidak ditemukan'
                ], 404);
            }

            return response()->json([
                'status' => 'success',
                'data' => new KategoriResource($Kategori)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}