<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChangePasswordRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Models\Berita;
use App\Services\AuthService;
use Illuminate\Http\Request;
use App\Services\BeritaService;


class ProfileController extends Controller
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function index()
    {
        $user = $this->authService->getProfile();
        // dd($user);
        return view('profil', ['user' => $user]);
    }

       public function adminProfile()
    {
        $user = $this->authService->getProfile();
        return view('admin.profile', ['user' => $user]);
    }

    public function updateProfile(Request $request)
    {
        try {
            // dd($request);
            $validated = $request->validate([
                'nama' => 'required|string|max:255',
                'email' => 'required|string|email|max:255',
                'no_hp' => 'nullable|string|max:15',
            ]);
            $user = $this->authService->updateProfile($validated);

            return back()->with('success', 'Profile berhasil diperbarui!');
        } catch (\Exception $e) {
            // dd($e);
            return back()->with('error', 'Gagal memperbarui profile: ' . $e->getMessage());
        }
    }

    public function changePassword(Request $request)
    {
        try {
            // dd($request->all());
            $validated = $request->validate([
                'current_password' => 'required|string',
                'new_password' => 'required|string|min:8|confirmed',
            ]);

            $this->authService->changePassword(
                $validated['current_password'],
                $validated['new_password']
            );

            return back()->with('success', 'Password berhasil diubah!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengubah password: ' . $e->getMessage());
        }
    }
}
