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
        $this->logStep('upload_start', [
            'original_name' => $file->getClientOriginalName(),
            'mime' => $file->getMimeType(),
            'size_bytes' => $file->getSize(),
            'disk' => $disk,
            'path' => $path,
            'filename' => $filename,
            'force_compression' => $forceCompression,
            'compression_enabled' => $this->isCompressionEnabled(),
            'target_max_bytes' => $targetMaxBytes,
            'target_width' => $targetWidth,
            'target_height' => $targetHeight,
            'output_extension' => $outputExtension,
        ]);

        $storedPath = $filename
            ? $file->storeAs($path, $filename, $disk)
            : $file->store($path, $disk);

        $fullPath = Storage::disk($disk)->path($storedPath);
        $this->ensureWritableUploadPermissions($fullPath);
        $this->logStep('upload_stored', [
            'stored_path' => $storedPath,
            'full_path' => $fullPath,
            'exists' => file_exists($fullPath),
            'writable' => is_writable(dirname($fullPath)),
            'initial_bytes' => @filesize($fullPath) ?: 0,
        ]);

        if ($forceCompression || $this->isCompressionEnabled()) {
            $processedPath = $this->compressImage($fullPath, $targetMaxBytes, $targetWidth, $targetHeight, $outputExtension);
            $diskRoot = rtrim(Storage::disk($disk)->path(''), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
            if (str_starts_with($processedPath, $diskRoot)) {
                $storedPath = ltrim(substr($processedPath, strlen($diskRoot)), DIRECTORY_SEPARATOR);
            }
            $this->ensureWritableUploadPermissions($processedPath);
            $this->logStep('upload_processed', [
                'processed_path' => $processedPath,
                'stored_path_after_process' => $storedPath,
                'final_bytes' => @filesize($processedPath) ?: 0,
            ]);
        } else {
            $this->logStep('upload_processing_skipped', [
                'reason' => 'compression disabled and forceCompression=false',
                'full_path' => $fullPath,
            ]);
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
            $this->logStep('compress_skip', ['reason' => 'file_missing', 'full_path' => $fullPath]);
            return $fullPath;
        }

        // Skip SVG compression (handled by different tooling).
        $extension = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
        if ($extension === 'svg') {
            $this->logStep('compress_skip', ['reason' => 'svg', 'full_path' => $fullPath]);
            return $fullPath;
        }

        if (! class_exists(ImageManager::class)) {
            Log::warning('Intervention Image class not found. Image compression skipped.');
            $this->logStep('compress_skip', ['reason' => 'image_manager_class_missing', 'full_path' => $fullPath]);
            return $fullPath;
        }

        $quality = max(1, min(100, (int) SettingsHelper::get('image_compression_quality', 80)));
        $manager = $this->resolveImageManager();
        if (! $manager) {
            // For forced resize/target flows, fail clearly instead of silently skipping.
            if ($targetMaxBytes || ($targetWidth && $targetHeight)) {
                $this->logStep('compress_fail', [
                    'reason' => 'gd_imagick_missing_for_forced_processing',
                    'full_path' => $fullPath,
                ]);
                throw new \RuntimeException('Image processing is unavailable on server (GD/Imagick missing). Please contact hosting support.');
            }
            $this->logStep('compress_skip', ['reason' => 'gd_imagick_missing', 'full_path' => $fullPath]);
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
                    if (method_exists($image, 'coverDown')) {
                        $image->coverDown($targetWidth, $targetHeight);
                    } else {
                        $image->cover($targetWidth, $targetHeight);
                    }
                }
                $encoder = match ($targetExtension) {
                    'jpg', 'jpeg' => new JpegEncoder(quality: $attemptQuality, progressive: true, strip: true),
                    'webp' => new WebpEncoder(quality: $attemptQuality, strip: true),
                    'png' => new PngEncoder(interlaced: false, indexed: true),
                    'gif' => new GifEncoder(interlaced: false),
                    default => new AutoEncoder(),
                };

                $encoded = $image->encode($encoder);
                $tmpPath = tempnam(dirname($fullPath), 'img-opt-');
                if ($tmpPath === false) {
                    return $fullPath;
                }

                $encoded->save($tmpPath);
                $optimizedSize = @filesize($tmpPath) ?: 0;

                // Always replace on format conversion; otherwise replace only if smaller.
                $currentSize = @filesize($fullPath) ?: 0;
                if ($optimizedSize > 0 && ($isConverting || $currentSize === 0 || $optimizedSize <= $currentSize)) {
                    $renamed = @rename($tmpPath, $targetPath);
                    if (! $renamed && file_exists($tmpPath)) {
                        $copied = @copy($tmpPath, $targetPath);
                        if ($copied) {
                            @unlink($tmpPath);
                            $renamed = true;
                        }
                    }
                    if ($renamed) {
                        $this->ensureWritableUploadPermissions($targetPath);
                    }
                    $this->logStep('replace_attempt', [
                        'tmp_path' => $tmpPath,
                        'target_path' => $targetPath,
                        'renamed' => $renamed,
                        'tmp_exists_after' => file_exists($tmpPath),
                        'target_exists_after' => file_exists($targetPath),
                        'target_perms' => file_exists($targetPath) ? substr(sprintf('%o', fileperms($targetPath)), -4) : null,
                    ]);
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

            // If still above target, progressively downscale and retry lower qualities.
            if ($targetMaxBytes && $targetWidth && $targetHeight) {
                $currentSize = @filesize($fullPath) ?: 0;
                if ($currentSize > $targetMaxBytes) {
                    $scaleSteps = [0.9, 0.8, 0.7, 0.6, 0.5, 0.4];
                    $retryQualities = [60, 50, 40, 30, 25, 20, 15, 10];
                    foreach ($scaleSteps as $scale) {
                        $scaledWidth = max(1, (int) floor($targetWidth * $scale));
                        $scaledHeight = max(1, (int) floor($targetHeight * $scale));
                        foreach ($retryQualities as $attemptQuality) {
                            $image = $manager->read($fullPath);
                            if (method_exists($image, 'coverDown')) {
                                $image->coverDown($scaledWidth, $scaledHeight);
                            } else {
                                $image->cover($scaledWidth, $scaledHeight);
                            }
                            $encoder = match ($targetExtension) {
                                'jpg', 'jpeg' => new JpegEncoder(quality: $attemptQuality, progressive: true, strip: true),
                                'webp' => new WebpEncoder(quality: $attemptQuality, strip: true),
                                'png' => new PngEncoder(interlaced: false, indexed: true),
                                'gif' => new GifEncoder(interlaced: false),
                                default => new AutoEncoder(),
                            };

                            $encoded = $image->encode($encoder);
                            $tmpPath = tempnam(dirname($fullPath), 'img-opt-');
                            if ($tmpPath === false) {
                                continue;
                            }

                            $encoded->save($tmpPath);
                            $optimizedSize = @filesize($tmpPath) ?: 0;
                            $currentSize = @filesize($fullPath) ?: 0;
                            if ($optimizedSize > 0 && ($currentSize === 0 || $optimizedSize <= $currentSize)) {
                                $renamed = @rename($tmpPath, $targetPath);
                                if (! $renamed && file_exists($tmpPath)) {
                                    $copied = @copy($tmpPath, $targetPath);
                                    if ($copied) {
                                        @unlink($tmpPath);
                                        $renamed = true;
                                    }
                                }
                                if ($renamed) {
                                    $this->ensureWritableUploadPermissions($targetPath);
                                }
                                $this->logStep('replace_attempt_downscale', [
                                    'tmp_path' => $tmpPath,
                                    'target_path' => $targetPath,
                                    'renamed' => $renamed,
                                    'scaled_width' => $scaledWidth,
                                    'scaled_height' => $scaledHeight,
                                    'quality' => $attemptQuality,
                                    'target_perms' => file_exists($targetPath) ? substr(sprintf('%o', fileperms($targetPath)), -4) : null,
                                ]);
                                if ($isConverting && $targetPath !== $fullPath && file_exists($fullPath)) {
                                    @unlink($fullPath);
                                }
                                $fullPath = $targetPath;
                                $didReplace = true;
                                $currentSize = @filesize($fullPath) ?: 0;
                            } else {
                                @unlink($tmpPath);
                            }

                            if ($currentSize > 0 && $currentSize <= $targetMaxBytes) {
                                break 2;
                            }
                        }
                    }
                }
            }

            $finalSize = @filesize($fullPath) ?: 0;
            $this->logStep('compress_result', [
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

    private function logStep(string $step, array $context = []): void
    {
        Log::info('ImageUploadService.' . $step, $context);
    }

    private function ensureWritableUploadPermissions(string $path): void
    {
        $dir = dirname($path);
        if (is_dir($dir)) {
            @chmod($dir, 0775);
        }
        if (file_exists($path)) {
            @chmod($path, 0664);
        }
    }
}
