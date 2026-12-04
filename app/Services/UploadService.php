<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UploadService
{
    /**
     * Store a publicly accessible file under public/uploads and return its
     * relative path (e.g. "uploads/products/abc.jpg").
     */
    public function storePublic(UploadedFile $file, string $folder): string
    {
        $folder = trim($folder, '/');
        $directory = public_path('uploads/'.$folder);

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $name = Str::random(40).'.'.strtolower($file->getClientOriginalExtension());
        $file->move($directory, $name);

        return 'uploads/'.$folder.'/'.$name;
    }

    /**
     * Store a private document on the local (non public) disk.
     */
    public function storePrivate(UploadedFile $file, string $folder): string
    {
        return Storage::disk('local')->putFile(trim($folder, '/'), $file);
    }

    public function deletePublic(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/')) {
            $absolute = public_path($path);

            if (is_file($absolute)) {
                @unlink($absolute);
            }
        }
    }

    public function deletePrivate(?string $path): void
    {
        if ($path) {
            Storage::disk('local')->delete($path);
        }
    }
}
