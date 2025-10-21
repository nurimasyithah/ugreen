<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

class AuthService
{
    public function register(array $data)
    {
        DB::beginTransaction();
        try {
            $user = User::create([
                'nama' => $data['nama'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'no_hp' => $data['no_hp'] ?? null,
                'role' => 'user', // Default role
            ]);

            Auth::login($user);
            session()->regenerate();

            DB::commit();

            return [
                'user' => $user,
                'role' => $user->role
            ];
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Register Error: ' . $e->getMessage());
            throw $e;
        }
    }

    public function login(array $credentials)
    {
        if (Auth::attempt($credentials)) {
            session()->regenerate();

            $role = Auth::user()->role;

            if ($role === 'admin') {
                return 'admin'; // redirect ke dashboard admin
            } else {
                return 'user'; // redirect ke dashboard user
            }
        }

        return false;
    }


    public function logout()
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        return true;
    }

    public function getProfile()
    {
        return Auth::user();
    }
    public function updateProfile(array $data)
    {
        $user = Auth::user();
        $userDB = User::find($user->id);
        if (!$userDB) {
            throw new Exception("User not found.");
        }

        $userDB->nama = $data['nama'] ?? $userDB->nama;
        $userDB->email = $data['email'] ?? $userDB->email;
        $userDB->no_hp = $data['no_hp'] ?? $userDB->no_hp;

        $userDB->save();

        return $userDB;
    }

    public function changePassword($currentPassword, $newPassword)
    {
        $user = Auth::user();
        $userDB = User::find($user->id);
        if (!Hash::check($currentPassword, $userDB->password)) {
            throw new Exception("Current password is incorrect.");
        }

        $userDB->password = Hash::make($newPassword);
        $userDB->save();

        return true;
    }

}
