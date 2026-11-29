<?php

namespace Tests\Feature;

use App\Models\layanan as Layanan;
use App\Models\Portofolio;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPortofolioCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_and_update_portfolio_work_for_a_service(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->admin()->create());
        $branding = $this->createService('Branding');
        $illustration = $this->createService('Illustration');

        $this->get(route('admin.portofolio.create'))
            ->assertOk()
            ->assertSee('name="layanan_id"', false)
            ->assertSee('Branding')
            ->assertSee('Illustration');

        $this->post(route('admin.portofolio.store'), [
            'judul' => 'Brand Identity',
            'kategori' => 'Branding',
            'deskripsi' => 'A complete visual identity.',
            'layanan_id' => $branding->id,
            'gambar' => UploadedFile::fake()->image('brand.png'),
        ])->assertRedirect(route('admin.portofolio.index'));

        $portfolio = Portofolio::query()->where('judul', 'Brand Identity')->firstOrFail();
        $this->assertSame($branding->id, $portfolio->layanan->id);
        $this->assertTrue($branding->portofolios()->whereKey($portfolio->id)->exists());
        Storage::disk('public')->assertExists($portfolio->gambar);

        $this->get(route('admin.portofolio.edit', $portfolio))
            ->assertOk()
            ->assertSee('name="layanan_id"', false)
            ->assertSee('Branding')
            ->assertSee('Illustration');

        $this->put(route('admin.portofolio.update', $portfolio), [
            'judul' => 'Brand Identity',
            'kategori' => 'Branding',
            'deskripsi' => 'A complete visual identity.',
            'layanan_id' => $illustration->id,
        ])->assertRedirect(route('admin.portofolio.index'));

        $this->assertDatabaseHas('portofolio', [
            'id' => $portfolio->id,
            'layanan_id' => $illustration->id,
        ]);
        $this->assertSame($portfolio->gambar, $portfolio->fresh()->gambar);
    }

    public function test_admin_cannot_assign_portfolio_work_to_a_missing_service(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->admin()->create());

        $this->from(route('admin.portofolio.create'))
            ->post(route('admin.portofolio.store'), [
                'judul' => 'Unlinked Work',
                'kategori' => 'Branding',
                'deskripsi' => 'A visual identity project.',
                'layanan_id' => 999,
                'gambar' => UploadedFile::fake()->image('work.png'),
            ])
            ->assertSessionHasErrors('layanan_id');

        $this->assertDatabaseCount('portofolio', 0);
    }

    public function test_admin_must_assign_portfolio_work_to_a_service(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->admin()->create());

        $this->from(route('admin.portofolio.create'))
            ->post(route('admin.portofolio.store'), [
                'judul' => 'Unassigned Work',
                'kategori' => 'Branding',
                'deskripsi' => 'A visual identity project.',
                'gambar' => UploadedFile::fake()->image('work.png'),
            ])
            ->assertSessionHasErrors('layanan_id');

        $this->assertDatabaseCount('portofolio', 0);
    }

    public function test_deleting_a_service_preserves_and_unlinks_its_portfolio_work(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $service = $this->createService('Branding');
        $portfolio = $this->createPortfolio($service);

        $this->delete(route('admin.layanan.destroy', $service))
            ->assertRedirect(route('admin.layanan.index'));

        $this->assertDatabaseHas('portofolio', [
            'id' => $portfolio->id,
            'layanan_id' => null,
            'judul' => 'Portfolio Work',
        ]);
    }

    public function test_guest_sees_portfolio_work_under_its_active_service_only(): void
    {
        $activeService = $this->createService('Public Branding');
        $inactiveService = $this->createService('Private Illustration', 'Nonaktif');
        $publicWork = $this->createPortfolio($activeService, 'Public Project');
        $this->createPortfolio($inactiveService, 'Private Project');
        $this->createPortfolio(null, 'Unassigned Project');

        $this->get(route('menu'))
            ->assertOk()
            ->assertSee('Public Branding')
            ->assertSee('Public Project')
            ->assertSee($publicWork->gambar_url, false)
            ->assertDontSee('Private Illustration')
            ->assertDontSee('Private Project')
            ->assertDontSee('Unassigned Project');
    }

    public function test_guest_portfolio_uses_the_admin_four_column_layout(): void
    {
        $branding = $this->createService('Public Branding');
        $illustration = $this->createService('Public Illustration');
        $this->createPortfolio($branding, 'Brand Project');
        $this->createPortfolio($illustration, 'Illustration Project');

        $response = $this->get(route('menu'))
            ->assertOk()
            ->assertSee('Brand Project')
            ->assertSee('Illustration Project')
            ->assertSee('Service: Public Branding')
            ->assertSee('Service: Public Illustration')
            ->assertSee('margin_top', false);

        $columnClass = 'class="col-md-3 col-sm-6 col-xs-6 col-xxs-12 fh5co-item-wrap"';
        $this->assertSame(4, substr_count($response->getContent(), $columnClass));
    }

    public function test_guest_can_expand_long_service_descriptions(): void
    {
        $longDescription = str_repeat('This creative service includes a tailored design process. ', 5);
        $this->createService('Detailed Service')->update(['deskripsi' => $longDescription]);

        $this->get(route('menu'))
            ->assertOk()
            ->assertSee('<details class="service-description">', false)
            ->assertSee('Read more')
            ->assertSee('Read less')
            ->assertSee($longDescription);
    }

    public function test_guest_does_not_see_expand_controls_for_short_service_descriptions(): void
    {
        $this->createService('Short Service')->update(['deskripsi' => 'A concise description.']);

        $this->get(route('menu'))
            ->assertOk()
            ->assertSee('class="service-description__full"', false)
            ->assertDontSee('Read more')
            ->assertDontSee('Read less');
    }

    private function createService(string $name, string $status = 'Aktif'): Layanan
    {
        return Layanan::query()->create([
            'nama_layanan' => $name,
            'kategori' => 'Branding',
            'deskripsi' => $name.' service description',
            'harga_mulai' => 100000,
            'status' => $status,
        ]);
    }

    private function createPortfolio(?Layanan $service, string $title = 'Portfolio Work'): Portofolio
    {
        return Portofolio::query()->create([
            'judul' => $title,
            'kategori' => 'Branding',
            'deskripsi' => 'A portfolio project description.',
            'gambar' => 'portofolio/'.$title.'.jpg',
            'layanan_id' => $service?->id,
        ]);
    }
}
