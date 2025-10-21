<!-- filepath: c:\Users\LENOVO\Documents\semester 7\ugreen\Project-ugreen\resources\views\admin\profile.blade.php -->
@extends('layouts.app')

@section('title', 'Profil User')

@section('content')
    <div class="space-y-6 my-36 w-full flex justify-center items-center">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 w-3/4">
            <!-- Profile Card -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200">
                    <div class="text-center">
                        <!-- Profile Image -->
                        <div class="relative mx-auto w-32 h-32 mb-6">
                            <img src="https://ui-avatars.com/api/?name={{ $user->nama }}&color=2D4F2B&background=E8F5E8&size=128"
                                alt="Profile" class="w-32 h-32 rounded-full object-cover border-4 border-[#2D4F2B]/20">
                        </div>

                        <!-- Basic Info -->
                        <div class="space-y-2">
                            <h3 class="text-xl font-semibold text-gray-900">{{ $user->nama }}</h3>
                            {{-- <p class="text-gray-600">Admin Humas</p> --}}
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200 mt-6">
                    <h4 class="font-semibold text-gray-900 mb-4">{{ __('profile.quick_actions.title') }}</h4>
                    <div class="space-y-3">
                        <button onclick="openChangePasswordModal()"
                            class="w-full flex items-center gap-3 px-4 py-3 text-left rounded-lg hover:bg-gray-50 transition-colors">
                            <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 7a2 2 0 012 2m0 0a2 2 0 012 2m-2-2a2 2 0 00-2 2m2-2V9a2 2 0 00-2-2m-2 2h.01M12 12h.01M9 12h.01M12 15h.01M9 15h.01M12 18h.01M9 18h.01" />
                                </svg>
                            </div>
                            <div>
                                <div class="font-medium text-gray-900">{{ __('profile.quick_actions.change_password.title') }}</div>
                                <div class="text-sm text-gray-500">{{ __('profile.quick_actions.change_password.description') }}</div>
                            </div>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Form Section -->
            <div class="lg:col-span-2 space-y-6">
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
                            <h2 class="text-lg font-semibold text-gray-900">{{ __('profile.personal_info.title') }}</h2>
                            <p class="text-sm text-gray-600">{{ __('profile.personal_info.subtitle') }}</p>
                        </div>
                        <button onclick="editMode()"
                            class="px-4 py-2 bg-[#2D4F2B] text-white rounded-lg hover:bg-[#1E3A1C] transition-colors">
                            <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Edit Profile
                        </button>
                    </div>
                
                    <form action="{{ route('profil.update') }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('profile.personal_info.fields.full_name') }}</label>
                                <input type="text" name="nama" value="{{ old('nama', $user->nama) }}"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2D4F2B] focus:border-[#2D4F2B] transition-all"
                                    readonly>
                                @error('nama')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('profile.personal_info.fields.email') }}</label>
                                <input type="email" name="email" value="{{ old('email', $user->email) }}"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2D4F2B] focus:border-[#2D4F2B] transition-all"
                                    readonly>
                                @error('email')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('profile.personal_info.fields.phone_number') }}</label>
                                <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2D4F2B] focus:border-[#2D4F2B] transition-all"
                                    readonly>
                                @error('no_hp')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Hidden Save Button (shown when in edit mode) -->
                        <div id="saveButtons" class="hidden pt-4 border-t border-gray-200">
                            <div class="flex gap-3">
                                <button type="submit"
                                    class="px-6 py-3 bg-[#2D4F2B] text-white rounded-lg hover:bg-[#1E3A1C] transition-colors">
                                    <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                    {{ __('profile.personal_info.save_changes_button') }}
                                </button>
                                <button type="button" onclick="cancelEdit()"
                                    class="px-6 py-3 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                                    {{ __('profile.personal_info.cancel_button') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Change Photo -->
    <div id="changePhotoModal"
        class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-xl max-w-md w-full p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">{{ __('profile.change_photo_modal.title') }}</h3>
                <button onclick="closeChangePhotoModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="space-y-4">
                <div class="text-center">
                    <img id="previewImage"
                        src="https://ui-avatars.com/api/?name=Maria+Sari&color=2D4F2B&background=E8F5E8&size=128"
                        alt="Preview" class="w-24 h-24 rounded-full mx-auto mb-4">
                </div>

                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center">
                    <input type="file" id="photoInput" accept="image/*" class="hidden" onchange="previewPhoto(event)">
                    <label for="photoInput" class="cursor-pointer" disabled>
                        <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" stroke="currentColor" fill="none"
                            viewBox="0 0 48 48">
                            <path
                                d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <span class="text-[#2D4F2B] font-medium">{{ __('profile.change_photo_modal.upload_area.click_to_upload') }}</span>
                        <p class="text-gray-500 text-sm mt-1">{{ __('profile.change_photo_modal.upload_area.file_format') }}</p>
                    </label>
                </div>

                <div class="flex gap-3">
                    <button onclick="uploadPhoto()"
                        class="flex-1 px-4 py-2 bg-[#2D4F2B] text-white rounded-lg hover:bg-[#1E3A1C] transition-colors">
                        {{ __('profile.change_photo_modal.upload_button') }}
                    </button>
                    <button onclick="closeChangePhotoModal()"
                        class="flex-1 px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                        {{ __('profile.change_photo_modal.cancel_button') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modal Change Password -->
    <div id="changePasswordModal"
        class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-xl max-w-md w-full p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">{{ __('profile.change_password_modal.title') }}</h3>
                <button onclick="closeChangePasswordModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form action="{{ route('profil.change-password') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('profile.change_password_modal.fields.current_password') }}</label>
                    <input type="password" name="current_password"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2D4F2B] focus:border-[#2D4F2B] transition-all"
                        required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('profile.change_password_modal.fields.new_password') }}</label>
                    <input type="password" name="new_password"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2D4F2B] focus:border-[#2D4F2B] transition-all"
                        required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('profile.change_password_modal.fields.confirm_password') }}</label>
                    <input type="password" name="new_password_confirmation"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2D4F2B] focus:border-[#2D4F2B] transition-all"
                        required>
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="submit"
                        class="flex-1 px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition-colors">
                        {{ __('profile.change_password_modal.change_button') }}
                    </button>
                    <button type="button" onclick="closeChangePasswordModal()"
                        class="flex-1 px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                        {{ __('profile.change_password_modal.cancel_button') }}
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
            const inputs = document.querySelectorAll('input:not([class*="bg-gray-50"])');
            const textareas = document.querySelectorAll('textarea');
            const saveButtons = document.getElementById('saveButtons');

            // Reset values (in real app, store original values)
            location.reload(); // Simple reset for demo
        }

        // Modal Functions
        function openChangePhotoModal() {
            document.getElementById('changePhotoModal').classList.remove('hidden');
        }

        function closeChangePhotoModal() {
            document.getElementById('changePhotoModal').classList.add('hidden');
        }

        function openChangePasswordModal() {
            document.getElementById('changePasswordModal').classList.remove('hidden');
        }

        function closeChangePasswordModal() {
            document.getElementById('changePasswordModal').classList.add('hidden');
        }

        // Photo Preview
        function previewPhoto(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    document.getElementById('previewImage').src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        }

        function uploadPhoto() {
            // Simulate upload
            alert('Foto berhasil diupload!');
            closeChangePhotoModal();
        }

        // Close modals when clicking outside
        document.getElementById('changePhotoModal').addEventListener('click', function (e) {
            if (e.target === this) {
                closeChangePhotoModal();
            }
        });

        document.getElementById('changePasswordModal').addEventListener('click', function (e) {
            if (e.target === this) {
                closeChangePasswordModal();
            }
        });
    </script>
@endsection
