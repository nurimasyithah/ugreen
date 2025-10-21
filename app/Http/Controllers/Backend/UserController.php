<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Services\UserService;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;

class UserController extends Controller
{
    protected $UserService;

    public function __construct(UserService $UserService)
    {
        $this->UserService = $UserService;
    }

    public function index(Request $request)
    {
        try {
            $lang = $request->get('lang', 'id'); // default 'id'
            $Users = $this->UserService->getAll($lang);
            // dd($Users);
            return response()->json([
                'status' => 'success',
                'data' => UserResource::collection($Users)->map(function ($User) {
                    return new UserResource($User->resource);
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
            $User = $this->UserService->getById($id, $lang);

            if (!$User) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'User tidak ditemukan'
                ], 404);
            }
            return response()->json([
                'status' => 'success',
                'data' => new UserResource($User)
            ]);
        } catch (\Exception $e) {
            error_log($e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // public function store(StoreUserRequest $request)
    // {
    //     try {
    //         $serviceResponse = $this->UserService->createUserWithTranslations($request->validated());


    //         // Return dengan semua translations
    //         $data = new UserResource($serviceResponse);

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

    // public function update($id, StoreUserRequest $request)
    // {
    //     try {
    //         $serviceResponse = $this->UserService->updateUserWithTranslations($id, $request->validated());

    //         if (!$serviceResponse->status) {
    //             return $this->handleServiceErrorWithResponse($serviceResponse->toArray());
    //         }

    //         // Return dengan semua translations
    //         $data = new UserResource($serviceResponse->data);

    //         return $this->responseSuccess($data, 'Product updated successfully');
    //     } catch (\Exception $e) {
    //         return $this->responseInternalServerError($e->getMessage());
    //     }
    // }
}