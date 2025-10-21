<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    protected $AuthService;

    public function __construct(AuthService $AuthService)
    {
        $this->AuthService = $AuthService;
    }

    public function showRegister()
    {
        return view('register');
    }

    public function register(RegisterRequest $request)
    {
        try {
            $validated = $request->validated();
            $result = $this->AuthService->register($validated);

            // ✅ Check user role and redirect accordingly
            if ($result['role'] === 'admin') {
                return redirect()->route('admin.dashboard')
                    ->with('success', 'Selamat datang di Dashboard Admin, ' . $result['user']->nama . '!');
            } else {
                return redirect()->route('beranda')
                    ->with('success', 'Pendaftaran berhasil! Selamat datang, ' . $result['user']->nama . '!');
            }
        } catch (\Exception $e) {
            Log::error('Register Error: ' . $e->getMessage());

            return redirect()->back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->with('error', 'Terjadi kesalahan saat mendaftar. Silakan coba lagi.');
        }
    }

    public function showLogin()
    {
        return view('login');
    }

    public function login(LoginRequest $request)
    {
        try {
            $validated = $request->validated();
            $response = $this->AuthService->login($validated);

            if ($response) {
                if ($response === 'admin') {
                    return redirect()->route('admin.dashboard')
                        ->with('success', 'Selamat datang kembali, ' . auth()->user()->nama . '!');
                } else {
                    return redirect()->route('beranda')
                        ->with('success', 'Login berhasil! Selamat datang, ' . auth()->user()->nama . '!');
                }
            }

            return redirect()->back()
                ->withInput($request->only('email'))
                ->with('error', 'Email atau password salah.');
        } catch (\Exception $e) {
            Log::error('Login Error: ' . $e->getMessage());

            return redirect()->back()
                ->withInput($request->only('email'))
                ->with('error', 'Terjadi kesalahan saat login. Silakan coba lagi.');
        }
    }

    public function logout()
    {
        try {
            $this->AuthService->logout();

            return redirect()->route('beranda')
                ->with('success', 'Anda berhasil logout.');
        } catch (\Exception $e) {
            Log::error('Logout Error: ' . $e->getMessage());

            return redirect()->route('beranda')
                ->with('error', 'Terjadi kesalahan saat logout.');
        }
    }
}
