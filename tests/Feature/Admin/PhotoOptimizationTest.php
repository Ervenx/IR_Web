<?php

namespace Tests\Feature\Admin;

use App\Models\Creator;
use App\Models\User;
use App\Models\Work;
use App\Support\ImageOptimizer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PhotoOptimizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->actingAs(User::factory()->create());
    }

    private function storedSize(string $path): array
    {
        $info = getimagesizefromstring(Storage::disk('public')->get($path));

        return [$info[0], $info[1], $info['mime']];
    }

    public function test_large_creator_photo_is_resized_and_converted_to_webp(): void
    {
        $this->post(route('admin.creators.store'), [
            'name' => 'Foto Besar',
            'batch_year' => 2023,
            'is_active' => '1',
            'photo' => UploadedFile::fake()->image('besar.jpg', 2400, 1800),
        ])->assertRedirect();

        $photo = Creator::sole()->photo;
        $this->assertStringStartsWith('creators/', $photo);
        $this->assertStringEndsWith('.webp', $photo);
        $this->assertSame([ImageOptimizer::MAX_EDGE, 900, 'image/webp'], $this->storedSize($photo));
    }

    public function test_small_work_photo_keeps_its_size(): void
    {
        $creator = Creator::factory()->create();

        $this->post(route('admin.works.store'), [
            'title' => 'Foto Kecil',
            'description' => 'Deskripsi',
            'category' => 'Perlombaan',
            'year' => 2026,
            'creators' => [$creator->id],
            'photo' => UploadedFile::fake()->image('kecil.png', 387, 350),
        ])->assertRedirect();

        $this->assertSame([387, 350, 'image/webp'], $this->storedSize(Work::sole()->photo));
    }

    public function test_png_transparency_is_preserved(): void
    {
        $image = imagecreatetruecolor(40, 40);
        imagesavealpha($image, true);
        imagefill($image, 0, 0, imagecolorallocatealpha($image, 0, 0, 0, 127));
        $path = tempnam(sys_get_temp_dir(), 'png');
        imagepng($image, $path);

        $webp = ImageOptimizer::toWebp(new UploadedFile($path, 'transparan.png', 'image/png', null, true));
        $result = imagecreatefromstring($webp);

        $this->assertSame(127, imagecolorsforindex($result, imagecolorat($result, 5, 5))['alpha']);
        unlink($path);
    }

    public function test_unreadable_image_falls_back_to_original_file(): void
    {
        $path = tempnam(sys_get_temp_dir(), 'bad');
        file_put_contents($path, 'bukan gambar');

        $this->assertNull(ImageOptimizer::toWebp(new UploadedFile($path, 'rusak.jpg', 'image/jpeg', null, true)));
        unlink($path);
    }
}
