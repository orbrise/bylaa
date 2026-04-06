<?php

namespace Database\Factories;

use App\Models\Ad;
use App\Models\AdImage;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * @extends Factory<AdImage>
 */
class AdImageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'ad_id' => Ad::factory(),
            'image_path' => 'pending',
            'image_url' => null,
            'is_primary' => false,
            'sort_order' => 0,
            'alt_text' => null,
            'file_size' => null,
            'mime_type' => null,
        ];
    }

    /**
     * Configure the factory.
     */
    public function configure(): static
    {
        return $this->afterCreating(function (AdImage $image): void {
            if ($image->image_path !== 'pending' && Storage::disk('public')->exists($image->image_path)) {
                return;
            }

            $file = UploadedFile::fake()->image(Str::uuid().'-'.Str::random(8).'.jpg', 640, 480);
            $path = $file->store('ads/'.$image->ad_id, 'public');
            $path = str_replace('\\', '/', $path);

            // Root-relative URL so images work regardless of APP_URL / vhost (symlink public/storage required).
            $publicUrl = '/storage/'.$path;

            $image->forceFill([
                'image_path' => $path,
                'image_url' => $publicUrl,
                'file_size' => (int) Storage::disk('public')->size($path),
                'mime_type' => 'image/jpeg',
                'alt_text' => $image->ad?->title,
            ])->save();
        });
    }
}
