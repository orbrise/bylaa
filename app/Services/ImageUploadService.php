<?php

namespace App\Services;

use App\Helpers\SettingsHelper;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Encoders\AutoEncoder;
use Intervention\Image\Encoders\GifEncoder;
use Intervention\Image\Encoders\JpegEncoder;
use Intervention\Image\Encoders\PngEncoder;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;

class ImageUploadService
{
    private static bool $missingDriverLogged = false;

    public function upload(
        UploadedFile $file,
        string $path = '',
        string $disk = 'public',
        ?string $filename = null,
        bool $forceCompression = false,
        ?int $targetMaxBytes = null,
        ?int $targetWidth = null,
        ?int $targetHeight = null,
        ?string $outputExtension = null
    ): string
    {
        $storedPath = $filename
            ? $file->storeAs($path, $filename, $disk)
            : $file->store($path, $disk);

        $fullPath = Storage::disk($disk)->path($storedPath);

        if ($forceCompression || $this->isCompressionEnabled()) {
            $processedPath = $this->compressImage($fullPath, $targetMaxBytes, $targetWidth, $targetHeight, $outputExtension);
            $diskRoot = rtrim(Storage::disk($disk)->path(''), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
            if (str_starts_with($processedPath, $diskRoot)) {
                $storedPath = ltrim(substr($processedPath, strlen($diskRoot)), DIRECTORY_SEPARATOR);
            }
        }

        return $storedPath;
    }

    public function compressImage(
        string $fullPath,
        ?int $targetMaxBytes = null,
        ?int $targetWidth = null,
        ?int $targetHeight = null,
        ?string $outputExtension = null
    ): string
    {
        if (! file_exists($fullPath)) {
            return $fullPath;
        }

        // Skip SVG compression (handled by different tooling).
        $extension = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
        if ($extension === 'svg') {
            return $fullPath;
        }

        if (! class_exists(ImageManager::class)) {
            Log::warning('Intervention Image class not found. Image compression skipped.');
            return $fullPath;
        }

        $quality = max(1, min(100, (int) SettingsHelper::get('image_compression_quality', 80)));
        $manager = $this->resolveImageManager();
        if (! $manager) {
            // For forced resize/target flows, fail clearly instead of silently skipping.
            if ($targetMaxBytes || ($targetWidth && $targetHeight)) {
                throw new \RuntimeException('Image processing is unavailable on server (GD/Imagick missing). Please contact hosting support.');
            }
            return $fullPath;
        }

        try {
            $originalSize = @filesize($fullPath) ?: 0;
            $didReplace = false;
            $optimizedSize = 0;
            $targetExtension = strtolower($outputExtension ?: $extension);
            if (! in_array($targetExtension, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
                $targetExtension = $extension;
            }
            $isConverting = $targetExtension !== $extension;
            $targetPath = $isConverting
                ? preg_replace('/\.[^.]+$/', '.' . $targetExtension, $fullPath) ?: ($fullPath . '.' . $targetExtension)
                : $fullPath;

            // Try re-encoding multiple times to hit target size when provided.
            $attemptQualities = $targetMaxBytes ? [min($quality, 90), 80, 70, 60, 50, 40, 30, 25, 20, 15, 10] : [$quality];
            $attemptQualities = array_values(array_unique(array_filter($attemptQualities, fn ($q) => is_int($q) && $q >= 1 && $q <= 100)));

            foreach ($attemptQualities as $attemptQuality) {
                $image = $manager->read($fullPath);
                if ($targetWidth && $targetHeight) {
                    $image->cover($targetWidth, $targetHeight);
                }
                $encoder = match ($targetExtension) {
                    'jpg', 'jpeg' => new JpegEncoder(quality: $attemptQuality, progressive: true, strip: true),
                    'webp' => new WebpEncoder(quality: $attemptQuality, strip: true),
                    'png' => new PngEncoder(interlaced: false, indexed: true),
                    'gif' => new GifEncoder(interlaced: false),
                    default => new AutoEncoder(),
                };

                $encoded = $image->encode($encoder);
                $tmpPath = tempnam(sys_get_temp_dir(), 'img-opt-');
                if ($tmpPath === false) {
                    return $fullPath;
                }

                $encoded->save($tmpPath);
                $optimizedSize = @filesize($tmpPath) ?: 0;

                // Always replace on format conversion; otherwise replace only if smaller.
                $currentSize = @filesize($fullPath) ?: 0;
                if ($optimizedSize > 0 && ($isConverting || $currentSize === 0 || $optimizedSize <= $currentSize)) {
                    @rename($tmpPath, $targetPath);
                    if ($isConverting && $targetPath !== $fullPath && file_exists($fullPath)) {
                        @unlink($fullPath);
                    }
                    $fullPath = $targetPath;
                    $didReplace = true;
                    $currentSize = @filesize($fullPath) ?: 0;
                } else {
                    @unlink($tmpPath);
                }

                if ($targetMaxBytes && $currentSize > 0 && $currentSize <= $targetMaxBytes) {
                    break;
                }
            }

            $finalSize = @filesize($fullPath) ?: 0;
            if ($this->isCompressionDebugEnabled()) {
                Log::debug('Image compression result', [
                    'path' => $fullPath,
                    'extension' => $targetExtension,
                    'quality' => $quality,
                    'original_bytes' => $originalSize,
                    'optimized_bytes' => $optimizedSize,
                    'final_bytes' => $finalSize,
                    'replaced_original' => $didReplace,
                    'target_max_bytes' => $targetMaxBytes,
                    'target_width' => $targetWidth,
                    'target_height' => $targetHeight,
                ]);
            }

            if ($targetMaxBytes && $finalSize > 0 && $finalSize > $targetMaxBytes) {
                throw new \RuntimeException('Image could not be compressed under the target size.');
            }
        } catch (\Throwable $e) {
            Log::warning('Image compression failed: ' . $e->getMessage());
        }

        return $fullPath;
    }

    private function isCompressionEnabled(): bool
    {
        return filter_var(SettingsHelper::get('image_compression_enabled', false), FILTER_VALIDATE_BOOLEAN);
    }

    private function resolveImageManager(): ?ImageManager
    {
        if (extension_loaded('gd')) {
            return ImageManager::gd();
        }

        if (extension_loaded('imagick')) {
            return ImageManager::imagick();
        }

        if (! self::$missingDriverLogged) {
            self::$missingDriverLogged = true;
            Log::warning('Image compression skipped: GD/Imagick extension is missing.');
        }

        return null;
    }

    private function isCompressionDebugEnabled(): bool
    {
        if (config('app.debug')) {
            return true;
        }

        return filter_var(SettingsHelper::get('image_compression_debug', false), FILTER_VALIDATE_BOOLEAN);
    }
}
