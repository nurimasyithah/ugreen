<?php

namespace App\Traits;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;


trait ImageUploader
{
    /**
     * Fungsi untuk mengupload gambar
     *
     * @param  $image File gambar yang akan diupload
     * @return string URL gambar yang telah diupload
     */

    public function handleImageUpload($image): ?string
    {
        if (!$image) {
            return 'https://images.unsplash.com/photo-1709660628819-c8f1cb5d818b'; // Default image
        }

        $file = $image;

        // Validate file
        if (!$file->isValid()) {
            Log::warning('Invalid file uploaded');
            return 'https://images.unsplash.com/photo-1709660628819-c8f1cb5d818b'; // Return default on invalid
        }

        // Generate unique filename
        $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();

        // Store file in public/storage/products
        $path = $file->storeAs('products', $filename, 'public');

        if ($path) {
            $url = Storage::url($path); // Returns: /storage/products/filename.jpg
            Log::info('Image uploaded successfully: ' . $url);
            return $url;
        }

        Log::error('Failed to store uploaded file');
        return 'https://images.unsplash.com/photo-1709660628819-c8f1cb5d818b'; // Return default on failure
    }

        /**
     * Delete uploaded image
     */
    public function deleteUploadedImage(string $imageUrl): void
    {
        try {
            // Skip default image
            if ($imageUrl === 'https://images.unsplash.com/photo-1709660628819-c8f1cb5d818b') {
                return;
            }

            // Extract filename from URL (e.g., /storage/products/filename.jpg -> products/filename.jpg)
            $relativePath = str_replace('/storage/', '', $imageUrl);

            if (Storage::disk('public')->exists($relativePath)) {
                Storage::disk('public')->delete($relativePath);
                Log::info('Deleted uploaded image: ' . $relativePath);
            }
        } catch (\Exception $e) {
            Log::warning('Failed to delete uploaded image: ' . $e->getMessage());
        }
    }
}
