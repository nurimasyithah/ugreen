<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProdukRequest;
use App\Services\ProdukService;
use App\Http\Resources\ProdukResource;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    protected $produkService;

    public function __construct(ProdukService $produkService)
    {
        $this->produkService = $produkService;
    }

    public function index(Request $request)
    {
        try {
            $lang = $request->get('lang', 'id'); // default 'id'
            $produks = $this->produkService->getAllProduk($lang);
            
            return response()->json([
                'status' => 'success',
                'data' => ProdukResource::collection($produks)->map(function ($produk) use ($lang) {
                    return new ProdukResource($produk->resource, $lang);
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
            $lang = $request->get('lang', 'id'); // default 'id'
            $produk = $this->produkService->getProdukById($id, $lang);

            if (!$produk) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Produk tidak ditemukan'
                ], 404);
            }

            return response()->json([
                'status' => 'success',
                'data' => new ProdukResource($produk, $lang)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function store(StoreProdukRequest $request)
    {
        try {
            $serviceResponse = $this->produkService->createProdukWithTranslations($request->validated());


            // Return dengan semua translations
            $data = new ProdukResource($serviceResponse);

            return response()->json([
                'status' => 'success',
                'data' => $data,
                'message' => 'Product created successfully'
            ], 201);
        } catch (\Exception $e) {
             return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // public function update($id, StoreProdukRequest $request)
    // {
    //     try {
    //         $serviceResponse = $this->produkService->updateProdukWithTranslations($id, $request->validated());

    //         if (!$serviceResponse->status) {
    //             return $this->handleServiceErrorWithResponse($serviceResponse->toArray());
    //         }

    //         // Return dengan semua translations
    //         $data = new ProdukResource($serviceResponse->data);

    //         return $this->responseSuccess($data, 'Product updated successfully');
    //     } catch (\Exception $e) {
    //         return $this->responseInternalServerError($e->getMessage());
    //     }
    // }
}