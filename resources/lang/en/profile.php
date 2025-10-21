<?php

return [
    // Page Title
    'page_title' => 'User Profile',

    // Profile Card Section
    'profile_card' => [
        'profile_image_alt' => 'Profile',
        'change_photo_button' => 'Change Photo',
        'admin_role' => 'Public Relations Admin',
    ],

    // Quick Actions Section
    'quick_actions' => [
        'title' => 'Quick Actions',
        'change_password' => [
            'title' => 'Change Password',
            'description' => 'Update account security',
        ],
    ],

    // Personal Information Section
    'personal_info' => [
        'title' => 'Personal Information',
        'subtitle' => 'Update your basic profile information',
        'edit_button' => 'Edit Profile',
        'fields' => [
            'full_name' => 'Full Name',
            'email' => 'Email',
            'phone_number' => 'Phone Number',
        ],
        'save_changes_button' => 'Save Changes',
        'cancel_button' => 'Cancel',
    ],

    // Change Photo Modal
    'change_photo_modal' => [
        'title' => 'Change Profile Photo',
        'preview_alt' => 'Preview',
        'upload_area' => [
            'click_to_upload' => 'Click to upload photo',
            'file_format' => 'PNG, JPG up to 5MB',
        ],
        'upload_button' => 'Upload Photo',
        'cancel_button' => 'Cancel',
    ],

    // Change Password Modal
    'change_password_modal' => [
        'title' => 'Change Password',
        'fields' => [
            'current_password' => 'Current Password',
            'new_password' => 'New Password',
            'confirm_password' => 'Confirm New Password',
        ],
        'change_button' => 'Change Password',
        'cancel_button' => 'Cancel',
    ],

    // Success Messages
    'messages' => [
        'profile_updated' => 'Profile updated successfully!',
        'password_changed' => 'Password changed successfully!',
        'photo_uploaded' => 'Photo uploaded successfully!',
    ],

    // Error Messages
    'errors' => [
        'update_failed' => 'Failed to update profile',
        'password_change_failed' => 'Failed to change password',
        'photo_upload_failed' => 'Failed to upload photo',
        'current_password_incorrect' => 'Current password is incorrect',
        'password_confirmation_mismatch' => 'Password confirmation does not match',
    ],

    // Validation Messages
    'validation' => [
        'name_required' => 'Full name is required',
        'email_required' => 'Email is required',
        'email_invalid' => 'Invalid email format',
        'phone_required' => 'Phone number is required',
        'current_password_required' => 'Current password is required',
        'new_password_required' => 'New password is required',
        'new_password_min' => 'New password must be at least 8 characters',
        'password_confirmation_required' => 'Password confirmation is required',
    ],

    // General UI Elements
    'ui' => [
        'close_button' => 'Close',
        'loading' => 'Processing...',
        'required_field' => 'Required',
        'optional_field' => 'Optional',
    ],
];
