<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBeritaRequest;
use App\Services\BeritaService;
use App\Http\Resources\BeritaResource;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    protected $BeritaService;

    public function __construct(BeritaService $BeritaService)
    {
        $this->BeritaService = $BeritaService;
    }

    public function index(Request $request)
    {
        try {
            $lang = $request->get('lang', 'id'); // default 'id'
            $Beritas = $this->BeritaService->getAllBerita($lang);
            // dd($Beritas);
            return response()->json([
                'status' => 'success',
                'data' => BeritaResource::collection($Beritas)->map(function ($Berita) use ($lang) {
                    return new BeritaResource($Berita->resource, $lang);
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
            $Berita = $this->BeritaService->getBeritaById($id, $lang);

            if (!$Berita) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Berita tidak ditemukan'
                ], 404);
            }
            return response()->json([
                'status' => 'success',
                'data' => new BeritaResource($Berita)
            ]);
        } catch (\Exception $e) {
            error_log($e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function store(StoreBeritaRequest $request)
    {
        try {
            $serviceResponse = $this->BeritaService->createBeritaWithTranslations($request->validated());


            // Return dengan semua translations
            $data = new BeritaResource($serviceResponse);
            dd($data);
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

    // public function update($id, StoreBeritaRequest $request)
    // {
    //     try {
    //         $serviceResponse = $this->BeritaService->updateBeritaWithTranslations($id, $request->validated());

    //         if (!$serviceResponse->status) {
    //             return $this->handleServiceErrorWithResponse($serviceResponse->toArray());
    //         }

    //         // Return dengan semua translations
    //         $data = new BeritaResource($serviceResponse->data);

    //         return $this->responseSuccess($data, 'Product updated successfully');
    //     } catch (\Exception $e) {
    //         return $this->responseInternalServerError($e->getMessage());
    //     }
    // }
}