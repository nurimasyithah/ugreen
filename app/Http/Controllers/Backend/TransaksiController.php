<?php

namespace App\Http\Controllers\Backend;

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
        try {
            $lang = $request->get('lang', 'id'); // default 'id'
            $Transaksis = $this->TransaksiService->getAllTransaksi($lang);
            // dd($Transaksis);
            return response()->json([
                'status' => 'success',
                'data' => TransaksiResource::collection($Transaksis)->map(function ($Transaksi) {
                    return new TransaksiResource($Transaksi->resource);
                })
            ]);
        } catch (\Exception $e) {
            error_log($e->getMessage());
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

    // public function store(StoreTransaksiRequest $request)
    // {
    //     try {
    //         $serviceResponse = $this->TransaksiService->createTransaksiWithTranslations($request->validated());


    //         // Return dengan semua translations
    //         $data = new TransaksiResource($serviceResponse);

    //         return response()->json([
    //             'status' => 'success',
    //             'data' => $data,
    //             'message' => 'Product created successfully'
    //         ], 201);
    //     } catch (\Exception $e) {
    //          return response()->json([
    //             'status' => 'error',
    //             'message' => $e->getMessage()
    //         ], 500);
    //     }
    // }

    // public function update($id, StoreTransaksiRequest $request)
    // {
    //     try {
    //         $serviceResponse = $this->TransaksiService->updateTransaksiWithTranslations($id, $request->validated());

    //         if (!$serviceResponse->status) {
    //             return $this->handleServiceErrorWithResponse($serviceResponse->toArray());
    //         }

    //         // Return dengan semua translations
    //         $data = new TransaksiResource($serviceResponse->data);

    //         return $this->responseSuccess($data, 'Product updated successfully');
    //     } catch (\Exception $e) {
    //         return $this->responseInternalServerError($e->getMessage());
    //     }
    // }
}