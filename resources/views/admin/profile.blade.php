<!-- filepath: /home/fajry/Projects/project-ugreen/resources/views/admin/profile.blade.php -->
@extends('layouts.admin')

@section('title', 'Profil Admin')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Profil Admin</h1>
            <p class="text-gray-600 mt-1">Kelola informasi profil dan pengaturan akun Anda</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Profile Card -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200">
                <div class="text-center">
                    <!-- Profile Image -->
                    <div class="relative mx-auto w-32 h-32 mb-6">
                        @php
                            $userName = $user->nama ?? 'Admin User';
                            $avatarUrl = "https://ui-avatars.com/api/?name=" . urlencode($userName) . "&color=2D4F2B&background=E8F5E8&size=128";
                        @endphp
                        <img src="{{ $avatarUrl }}"
                             alt="Profile"
                             class="w-32 h-32 rounded-full object-cover border-4 border-[#2D4F2B]/20">
                        <button onclick="openChangePhotoModal()"
                                class="absolute bottom-0 right-0 bg-[#2D4F2B] text-white p-2 rounded-full hover:bg-[#1E3A1C] transition-colors shadow-lg">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </button>
                    </div>

                    <!-- Basic Info -->
                    <div class="space-y-2">
                        <h3 class="text-xl font-semibold text-gray-900">{{ $user->nama ?? 'Admin User' }}</h3>
                        <p class="text-gray-600">{{ ucfirst($user->role ?? 'Admin') }}</p>
                        <div class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                            <div class="w-2 h-2 bg-green-400 rounded-full mr-2"></div>
                            Online
                        </div>
                    </div>

                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200 mt-6">
                <h4 class="font-semibold text-gray-900 mb-4">Aksi Cepat</h4>
                <div class="space-y-3">
                    <button onclick="openChangePasswordModal()"
                            class="w-full flex items-center gap-3 px-4 py-3 text-left rounded-lg hover:bg-gray-50 transition-colors">
                        <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m0 0a2 2 0 012 2m-2-2a2 2 0 00-2 2m2-2V9a2 2 0 00-2-2m-2 2h.01M12 12h.01M9 12h.01M12 15h.01M9 15h.01M12 18h.01M9 18h.01"/>
                            </svg>
                        </div>
                        <div>
                            <div class="font-medium text-gray-900">Ubah Password</div>
                            <div class="text-sm text-gray-500">Update keamanan akun</div>
                        </div>
                    </button>

                </div>
            </div>
        </div>

        <!-- Form Section -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Success/Error Messages -->
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                    <div class="flex items-center">
                        <svg class="h-5 w-5 text-green-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div class="text-sm text-green-700">
                            {{ session('success') }}
                        </div>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                    <div class="flex items-center">
                        <svg class="h-5 w-5 text-red-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div class="text-sm text-red-700">
                            {{ session('error') }}
                        </div>
                    </div>
                </div>
            @endif

            <!-- Personal Information -->
            <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900">Informasi Personal</h2>
                        <p class="text-sm text-gray-600">Update informasi dasar profil Anda</p>
                    </div>
                    <button onclick="editMode()"
                            class="px-4 py-2 bg-[#2D4F2B] text-white rounded-lg hover:bg-[#1E3A1C] transition-colors">
                        <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Edit Profile
                    </button>
                </div>

                <form action="{{ route('admin.profile.update') }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                            <input type="text"
                                   name="nama"
                                   value="{{ old('nama', $user->nama) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2D4F2B] focus:border-[#2D4F2B] transition-all"
                                   readonly>
                            @error('nama')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input type="email"
                                   name="email"
                                   value="{{ old('email', $user->email) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2D4F2B] focus:border-[#2D4F2B] transition-all"
                                   readonly>
                            @error('email')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nomor Telepon</label>
                            <input type="text"
                                   name="no_hp"
                                   value="{{ old('no_hp', $user->no_hp) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2D4F2B] focus:border-[#2D4F2B] transition-all"
                                   readonly>
                            @error('no_hp')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Role/Jabatan</label>
                            <input type="text"
                                   value="{{ ucfirst($user->role ?? 'Admin') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-50"
                                   readonly>
                        </div>
                    </div>

                    <!-- Hidden Save Button (shown when in edit mode) -->
                    <div id="saveButtons" class="hidden pt-4 border-t border-gray-200">
                        <div class="flex gap-3">
                            <button type="submit"
                                    class="px-6 py-3 bg-[#2D4F2B] text-white rounded-lg hover:bg-[#1E3A1C] transition-colors">
                                <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Simpan Perubahan
                            </button>
                            <button type="button"
                                    onclick="cancelEdit()"
                                    class="px-6 py-3 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                                Batal
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Activity Log -->

        </div>
    </div>
</div>

<!-- Modal Change Password -->
<div id="changePasswordModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-md w-full p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Ubah Password</h3>
            <button onclick="closeChangePasswordModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <form action="{{ route('admin.profile.change-password') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Password Saat Ini</label>
                <input type="password"
                       name="current_password"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2D4F2B] focus:border-[#2D4F2B] transition-all"
                       required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Password Baru</label>
                <input type="password"
                       name="new_password"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2D4F2B] focus:border-[#2D4F2B] transition-all"
                       required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password Baru</label>
                <input type="password"
                       name="new_password_confirmation"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2D4F2B] focus:border-[#2D4F2B] transition-all"
                       required>
            </div>

            <div class="flex gap-3 pt-4">
                <button type="submit" class="flex-1 px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition-colors">
                    Ubah Password
                </button>
                <button type="button" onclick="closeChangePasswordModal()" class="flex-1 px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Edit Mode Functions
function editMode() {
    const inputs = document.querySelectorAll('input[readonly]:not([class*="bg-gray-50"])');
    const textareas = document.querySelectorAll('textarea[readonly]');
    const saveButtons = document.getElementById('saveButtons');

    inputs.forEach(input => {
        input.removeAttribute('readonly');
        input.classList.remove('bg-gray-50');
        input.classList.add('bg-white');
    });

    textareas.forEach(textarea => {
        textarea.removeAttribute('readonly');
        textarea.classList.remove('bg-gray-50');
        textarea.classList.add('bg-white');
    });

    saveButtons.classList.remove('hidden');
}

function cancelEdit() {
    location.reload(); // Simple reset for demo
}

// Modal Functions
function openChangePasswordModal() {
    document.getElementById('changePasswordModal').classList.remove('hidden');
}

function closeChangePasswordModal() {
    document.getElementById('changePasswordModal').classList.add('hidden');
}

// Close modals when clicking outside
document.getElementById('changePasswordModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeChangePasswordModal();
    }
});
</script>
@endsection
