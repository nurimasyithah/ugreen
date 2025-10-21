<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNotifikasiRequest;
use App\Services\NotifikasiService;
use App\Http\Resources\NotifikasiResource;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    protected $NotifikasiService;

    public function __construct(NotifikasiService $NotifikasiService)
    {
        $this->NotifikasiService = $NotifikasiService;
    }

    public function index(Request $request)
    {
        try {
            $lang = $request->get('lang', 'id'); // default 'id'
            $Notifikasis = $this->NotifikasiService->getAllNotifikasi($lang);
            // dd($Notifikasis);
            return response()->json([
                'status' => 'success',
                'data' => NotifikasiResource::collection($Notifikasis)->map(function ($Notifikasi) {
                    return new NotifikasiResource($Notifikasi->resource);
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
            $Notifikasi = $this->NotifikasiService->getNotifikasiById($id, $lang);

            if (!$Notifikasi) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Notifikasi tidak ditemukan'
                ], 404);
            }
            return response()->json([
                'status' => 'success',
                'data' => new NotifikasiResource($Notifikasi)
            ]);
        } catch (\Exception $e) {
            error_log($e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // public function store(StoreNotifikasiRequest $request)
    // {
    //     try {
    //         $serviceResponse = $this->NotifikasiService->createNotifikasiWithTranslations($request->validated());


    //         // Return dengan semua translations
    //         $data = new NotifikasiResource($serviceResponse);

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

    // public function update($id, StoreNotifikasiRequest $request)
    // {
    //     try {
    //         $serviceResponse = $this->NotifikasiService->updateNotifikasiWithTranslations($id, $request->validated());

    //         if (!$serviceResponse->status) {
    //             return $this->handleServiceErrorWithResponse($serviceResponse->toArray());
    //         }

    //         // Return dengan semua translations
    //         $data = new NotifikasiResource($serviceResponse->data);

    //         return $this->responseSuccess($data, 'Product updated successfully');
    //     } catch (\Exception $e) {
    //         return $this->responseInternalServerError($e->getMessage());
    //     }
    // }
}