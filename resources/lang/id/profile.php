<?php

return [
    // Page Title
    'page_title' => 'Profil User',

    // Profile Card Section
    'profile_card' => [
        'profile_image_alt' => 'Profil',
        'change_photo_button' => 'Ubah Foto',
        'admin_role' => 'Admin Humas',
    ],

    // Quick Actions Section
    'quick_actions' => [
        'title' => 'Aksi Cepat',
        'change_password' => [
            'title' => 'Ubah Password',
            'description' => 'Update keamanan akun',
        ],
    ],

    // Personal Information Section
    'personal_info' => [
        'title' => 'Informasi Personal',
        'subtitle' => 'Update informasi dasar profil Anda',
        'edit_button' => 'Edit Profile',
        'fields' => [
            'full_name' => 'Nama Lengkap',
            'email' => 'Email',
            'phone_number' => 'Nomor Telepon',
        ],
        'save_changes_button' => 'Simpan Perubahan',
        'cancel_button' => 'Batal',
    ],

    // Change Photo Modal
    'change_photo_modal' => [
        'title' => 'Ubah Foto Profil',
        'preview_alt' => 'Preview',
        'upload_area' => [
            'click_to_upload' => 'Klik untuk upload foto',
            'file_format' => 'PNG, JPG hingga 5MB',
        ],
        'upload_button' => 'Upload Foto',
        'cancel_button' => 'Batal',
    ],

    // Change Password Modal
    'change_password_modal' => [
        'title' => 'Ubah Password',
        'fields' => [
            'current_password' => 'Password Saat Ini',
            'new_password' => 'Password Baru',
            'confirm_password' => 'Konfirmasi Password Baru',
        ],
        'change_button' => 'Ubah Password',
        'cancel_button' => 'Batal',
    ],

    // Success Messages
    'messages' => [
        'profile_updated' => 'Profil berhasil diperbarui!',
        'password_changed' => 'Password berhasil diubah!',
        'photo_uploaded' => 'Foto berhasil diupload!',
    ],

    // Error Messages
    'errors' => [
        'update_failed' => 'Gagal memperbarui profil',
        'password_change_failed' => 'Gagal mengubah password',
        'photo_upload_failed' => 'Gagal mengupload foto',
        'current_password_incorrect' => 'Password saat ini tidak benar',
        'password_confirmation_mismatch' => 'Konfirmasi password tidak sesuai',
    ],

    // Validation Messages
    'validation' => [
        'name_required' => 'Nama lengkap harus diisi',
        'email_required' => 'Email harus diisi',
        'email_invalid' => 'Format email tidak valid',
        'phone_required' => 'Nomor telepon harus diisi',
        'current_password_required' => 'Password saat ini harus diisi',
        'new_password_required' => 'Password baru harus diisi',
        'new_password_min' => 'Password baru minimal 8 karakter',
        'password_confirmation_required' => 'Konfirmasi password harus diisi',
    ],

    // General UI Elements
    'ui' => [
        'close_button' => 'Tutup',
        'loading' => 'Memproses...',
        'required_field' => 'Wajib diisi',
        'optional_field' => 'Opsional',
    ],
];
