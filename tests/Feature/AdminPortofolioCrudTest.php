<?php

namespace Tests\Feature;

use App\Models\Portofolio;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPortofolioCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_portofolio_list_and_create_form(): void
    {
        $this->actingAs(User::factory()->create());
        $portofolio = Portofolio::factory()->create(['judul' => 'Brand Identity Kopi Senja']);

        $this->get(route('admin.portofolio.index'))
            ->assertOk()
            ->assertSee('Portfolio Works')
            ->assertSee('Brand Identity Kopi Senja')
            ->assertSee(route('admin.portofolio.edit', $portofolio));

        $this->get(route('admin.portofolio.create'))
            ->assertOk()
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('name="judul"', false)
            ->assertSee('name="kategori"', false)
            ->assertSee('name="deskripsi"', false)
            ->assertSee('name="gambar"', false);
    }

    public function test_admin_can_create_portofolio_with_image_upload(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());

        $response = $this->post(route('admin.portofolio.store'), [
            'judul' => 'Landing Page Redesign',
            'kategori' => 'UI/UX Design',
            'deskripsi' => 'Redesign halaman utama untuk startup edukasi.',
            'gambar' => UploadedFile::fake()->image('landing.jpg', 800, 600),
            'klien' => 'EduStart',
            'tahun' => 2025,
        ]);

        $response->assertRedirect(route('admin.portofolio.index'));
        $this->assertDatabaseHas('portofolio', [
            'judul' => 'Landing Page Redesign',
            'kategori' => 'UI/UX Design',
            'klien' => 'EduStart',
            'tahun' => 2025,
        ]);

        $portofolio = Portofolio::firstOrFail();
        $this->assertStringStartsWith('portofolio/', $portofolio->gambar);
        Storage::disk('public')->assertExists($portofolio->gambar);
    }

    public function test_admin_can_update_portofolio_and_replace_image(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());

        $oldImage = UploadedFile::fake()->image('old.jpg')->store('portofolio', 'public');
        $portofolio = Portofolio::factory()->create(['gambar' => $oldImage]);

        $this->get(route('admin.portofolio.edit', $portofolio))->assertOk();

        $this->put(route('admin.portofolio.update', $portofolio), [
            'judul' => 'Judul Baru',
            'kategori' => 'Illustration',
            'deskripsi' => 'Deskripsi diperbarui.',
            'klien' => null,
            'tahun' => null,
        ])->assertRedirect(route('admin.portofolio.index'));

        $portofolio->refresh();
        $this->assertSame('Judul Baru', $portofolio->judul);
        $this->assertSame($oldImage, $portofolio->gambar);

        $this->put(route('admin.portofolio.update', $portofolio), [
            'judul' => 'Judul Baru',
            'kategori' => 'Illustration',
            'deskripsi' => 'Deskripsi diperbarui.',
            'gambar' => UploadedFile::fake()->image('new.png'),
        ])->assertRedirect(route('admin.portofolio.index'));

        $portofolio->refresh();
        $this->assertNotSame($oldImage, $portofolio->gambar);
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($portofolio->gambar);
    }

    public function test_admin_can_delete_portofolio_and_its_image(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());

        $image = UploadedFile::fake()->image('work.jpg')->store('portofolio', 'public');
        $portofolio = Portofolio::factory()->create(['gambar' => $image]);

        $this->delete(route('admin.portofolio.destroy', $portofolio))
            ->assertRedirect(route('admin.portofolio.index'));

        $this->assertDatabaseMissing('portofolio', ['id' => $portofolio->id]);
        Storage::disk('public')->assertMissing($image);
    }

    public function test_portofolio_input_is_validated(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());

        $this->from(route('admin.portofolio.create'))
            ->post(route('admin.portofolio.store'), [
                'judul' => '',
                'kategori' => 'Kategori Asing',
                'deskripsi' => '',
                'gambar' => UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'),
                'tahun' => 1990,
            ])
            ->assertSessionHasErrors(['judul', 'kategori', 'deskripsi', 'gambar', 'tahun']);

        $this->assertDatabaseCount('portofolio', 0);
    }

    public function test_guest_cannot_access_admin_portofolio_routes(): void
    {
        $this->get(route('admin.portofolio.index'))->assertRedirect(route('login'));
        $this->get(route('admin.portofolio.create'))->assertRedirect(route('login'));
    }
}
