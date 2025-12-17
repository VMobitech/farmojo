<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;

trait ImageUploadTrait
{
    /**
     * Upload an image and return the path
     *
     * @param UploadedFile $image
     * @param string $path
     * @return string
     */
    // protected function uploadImage(UploadedFile $image, string $path = 'uploads/images/'): string
    // {
    //     // Ensure path ends with a slash
    //     $path = rtrim($path, '/') . '/';
        
    //     $directory = public_path($path);

    //     // Create directory if it doesn't exist
    //     if (!File::exists($directory)) {
    //         File::makeDirectory($directory, 0755, true);
    //     }

    //     // Generate unique filename
    //     $filename = time() . '_' . str_replace(' ', '_', $image->getClientOriginalName());
        
    //     // Move the file
    //     $image->move($directory, $filename);

    //     // Return the relative path
    //     return $path . $filename;
    // }

    protected function uploadImage(UploadedFile $image, string $path = 'uploads/images/'): string
    {
        // Ensure path ends with a slash
        $path = rtrim($path, '/') . '/';
        
        $directory = public_path($path);

        // Create directory if it doesn't exist
        if (!File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        // Generate unique filename
        $filename = time() . '_' . uniqid() . '_' . str_replace(' ', '_', $image->getClientOriginalName());
        
        // Move the file
        $image->move($directory, $filename);

        // Return the relative path
        return $path . $filename;
    }

    
}
