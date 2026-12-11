<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

final class Media
{
    /** URL publik untuk path di disk "public" (atau URL penuh apa adanya). */
    public static function url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        // Saat request HTTP, pakai host dari request (cocok untuk domain Railway / IP LAN);
        // dari CLI/seeder fallback ke APP_URL. Di production paksa https.
        $base = null;
        if ((! app()->runningInConsole() || app()->runningUnitTests()) && app()->bound('request')) {
            $req = request();
            if ($req && $req->getHost() !== '') {
                $base = $req->getSchemeAndHttpHost();
            }
        }
        if (! $base) {
            $base = (string) config('app.url');
        }
        if (app()->environment('production') && str_starts_with($base, 'http://')) {
            $base = 'https://'.substr($base, 7);
        }

        return rtrim($base, '/').'/api/files/'.ltrim($path, '/');
    }

    /** Kebalikan url(): "http://host/storage/products/a.jpg" → "products/a.jpg". */
    public static function pathFromUrl(string $value): string
    {
        $pos = strpos($value, '/storage/');
        if ($pos !== false && (str_starts_with($value, 'http://') || str_starts_with($value, 'https://'))) {
            return substr($value, $pos + strlen('/storage/'));
        }

        return ltrim($value, '/');
    }

    public static function store(UploadedFile $file, string $dir): string
    {
        return $file->store($dir, 'public');
    }

    public static function delete(?string $path): void
    {
        if ($path && ! str_starts_with($path, 'http') && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
