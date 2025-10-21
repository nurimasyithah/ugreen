<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\UserService;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    protected $UserService;

    public function __construct(UserService $UserService)
    {
        $this->UserService = $UserService;
    }

    public function index(Request $request)
{
    $search = $request->get('search', '');
    $status = $request->get('status', '');
    $role = $request->get('role', '');

    $userCollection = $this->UserService->getAll();

    // Filter berdasarkan search jika ada
    if (!empty($search)) {
        $userCollection = $userCollection->filter(function ($user) use ($search) {
            $searchTerm = strtolower($search);

            // Search di nama user
            $nama = strtolower($user->nama ?? '');

            // Search di email user
            $email = strtolower($user->email ?? '');

            // Search di nomor HP
            $noHp = strtolower($user->no_hp ?? '');

            // Search di role
            $userRole = strtolower($user->role ?? '');

            // Search di username (jika ada)
            $username = strtolower($user->username ?? '');

            // Search di ID user
            $userId = strtolower((string)$user->id);

            return str_contains($nama, $searchTerm) ||
                   str_contains($email, $searchTerm) ||
                   str_contains($noHp, $searchTerm) ||
                   str_contains($userRole, $searchTerm) ||
                   str_contains($username, $searchTerm) ||
                   str_contains($userId, $searchTerm);
        })->values();
    }

    // Filter berdasarkan status jika ada
    if (!empty($status)) {
        $userCollection = $userCollection->filter(function ($user) use ($status) {
            return ($user->status ?? 'active') === $status;
        })->values();
    }

    // Filter berdasarkan role jika ada
    if (!empty($role)) {
        $userCollection = $userCollection->filter(function ($user) use ($role) {
            return ($user->role ?? 'customer') === $role;
        })->values();
    }

    // Jika request AJAX, return JSON
    if ($request->ajax()) {
        return response()->json([
            'success' => true,
            'data' => $userCollection,
            'count' => count($userCollection),
            'search' => $search,
            'filters' => [
                'status' => $status,
                'role' => $role
            ]
        ]);
    }

    return view('admin.user.index', [
        'data' => $userCollection,
        'users' => $userCollection // untuk stats calculation
    ]);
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

    public function destroy($id)
    {

        try {
            $existingUser = $this->UserService->getById($id);

            if (!$existingUser) {
                return redirect()->route('admin.user.index')
                    ->with('error', 'User tidak ditemukan!');
            }

            $this->UserService->delete($id);

            return redirect()->route('admin.user.index')
                ->with('success', 'User berhasil dihapus!');
        } catch (\Exception $e) {
            Log::error('Delete User Error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => $id
            ]);

            return redirect()->route('admin.user.index')
                ->with('error', 'Terjadi kesalahan sistem. Silakan coba lagi.');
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
