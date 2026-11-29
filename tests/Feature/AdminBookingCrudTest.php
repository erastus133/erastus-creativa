<?php

namespace Tests\Feature;

use App\Models\layanan as Layanan;
use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminBookingCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_bookings_and_create_form_with_active_services(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $this->createService('Branding');
        $this->createService('Unavailable Service', 'Nonaktif');

        $this->get(route('admin.booking'))
            ->assertOk()
            ->assertSee('Incoming Bookings')
            ->assertSee('Add Client Booking');

        $this->get(route('admin.booking.create'))
            ->assertOk()
            ->assertSee('name="nama"', false)
            ->assertSee('name="email"', false)
            ->assertSee('name="layanan_id"', false)
            ->assertSee('Branding')
            ->assertDontSee('Unavailable Service')
            ->assertSee('name="catatan_proyek"', false);
    }

    public function test_admin_can_create_booking_for_an_active_service(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $service = $this->createService('Branding');

        $response = $this->post(route('admin.booking.store'), [
            'nama' => 'Ari Client',
            'email' => 'ari@example.com',
            'layanan_id' => $service->id,
            'catatan_proyek' => 'Logo and visual identity package',
        ]);

        $response->assertRedirect(route('admin.booking'));
        $this->assertDatabaseHas('pelanggan', [
            'nama' => 'Ari Client',
            'email' => 'ari@example.com',
            'layanan_id' => $service->id,
            'paket_desain' => 'Branding',
            'status' => 'Pending',
        ]);

        $booking = Pelanggan::query()->where('nama', 'Ari Client')->firstOrFail();
        $this->assertSame($service->id, $booking->layanan->id);
        $this->assertTrue($service->bookings()->whereKey($booking->id)->exists());
    }

    public function test_admin_can_update_and_delete_booking_with_query_builder(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $oldService = $this->createService('Branding');
        $newService = $this->createService('UI/UX Design');
        $booking = Pelanggan::create([
            'nama' => 'Ari Client',
            'email' => 'ari@example.com',
            'paket_desain' => 'Branding',
            'layanan_id' => $oldService->id,
            'catatan_proyek' => 'Initial notes',
            'status' => 'Pending',
        ]);

        $this->get(route('admin.booking.edit', $booking->id))
            ->assertOk()
            ->assertSee('name="layanan_id"', false);

        $this->put(route('admin.booking.update', $booking->id), [
            'nama' => 'Ari Client Updated',
            'email' => 'ari.updated@example.com',
            'layanan_id' => $newService->id,
            'catatan_proyek' => 'Updated project notes',
            'status' => 'On Progress',
        ])->assertRedirect(route('admin.booking'));

        $this->assertDatabaseHas('pelanggan', [
            'id' => $booking->id,
            'nama' => 'Ari Client Updated',
            'layanan_id' => $newService->id,
            'paket_desain' => 'UI/UX Design',
            'status' => 'On Progress',
        ]);

        $this->put(route('admin.booking.updateStatus', $booking->id), [
            'status' => 'Completed',
        ])->assertRedirect(route('admin.booking'));

        $this->assertDatabaseHas('pelanggan', [
            'id' => $booking->id,
            'status' => 'Completed',
        ]);

        $this->delete(route('admin.booking.destroy', $booking->id))
            ->assertRedirect(route('admin.booking'));

        $this->assertDatabaseMissing('pelanggan', ['id' => $booking->id]);
    }

    public function test_inactive_service_cannot_be_selected_for_a_booking(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $service = $this->createService('Unavailable Service', 'Nonaktif');

        $this->from(route('admin.booking.create'))
            ->post(route('admin.booking.store'), [
                'nama' => 'Ari Client',
                'email' => 'ari@example.com',
                'layanan_id' => $service->id,
                'catatan_proyek' => 'Logo and visual identity package',
            ])
            ->assertSessionHasErrors('layanan_id');

        $this->assertDatabaseCount('pelanggan', 0);
    }

    public function test_legacy_booking_without_a_service_keeps_its_package_label(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $booking = Pelanggan::create([
            'nama' => 'Legacy Client',
            'email' => 'legacy@example.com',
            'paket_desain' => 'Old Design Package',
            'catatan_proyek' => 'Existing project notes',
            'status' => 'Pending',
        ]);

        $this->get(route('admin.booking'))
            ->assertOk()
            ->assertSee('Old Design Package');

        $this->get(route('admin.booking.edit', $booking->id))
            ->assertOk()
            ->assertSee('This older booking is not linked to a service yet.')
            ->assertSee('Old Design Package');
    }

    public function test_deleting_a_service_preserves_its_booking_and_package_snapshot(): void
    {
        $service = $this->createService('Branding');
        $booking = Pelanggan::create([
            'nama' => 'Ari Client',
            'email' => 'ari@example.com',
            'paket_desain' => 'Branding',
            'layanan_id' => $service->id,
            'catatan_proyek' => 'Logo and visual identity package',
            'status' => 'Pending',
        ]);

        $service->delete();

        $this->assertDatabaseHas('pelanggan', [
            'id' => $booking->id,
            'layanan_id' => null,
            'paket_desain' => 'Branding',
        ]);
    }

    public function test_admin_can_search_booking_by_service_name(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $service = $this->createService('Branding');
        Pelanggan::create([
            'nama' => 'Ari Client',
            'email' => 'ari@example.com',
            'paket_desain' => 'Branding',
            'layanan_id' => $service->id,
            'catatan_proyek' => 'Logo project',
            'status' => 'Pending',
        ]);
        Pelanggan::create([
            'nama' => 'Other Client',
            'email' => 'other@example.com',
            'paket_desain' => 'Old package',
            'catatan_proyek' => 'Different project',
            'status' => 'Pending',
        ]);

        $this->get(route('admin.booking', ['search' => 'Branding']))
            ->assertOk()
            ->assertSee('Ari Client')
            ->assertDontSee('Other Client');
    }

    public function test_guest_menu_displays_only_active_services(): void
    {
        $this->createService('Public Branding');
        $this->createService('Hidden Service', 'Nonaktif');

        $this->get(route('menu'))
            ->assertOk()
            ->assertSee('Public Branding')
            ->assertDontSee('Hidden Service');
    }

    public function test_booking_input_is_validated(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $this->from(route('admin.booking.create'))
            ->post(route('admin.booking.store'), [
                'nama' => '',
                'email' => 'not-an-email',
                'layanan_id' => '',
                'catatan_proyek' => '',
            ])
            ->assertSessionHasErrors(['nama', 'email', 'layanan_id', 'catatan_proyek']);

        $this->assertDatabaseCount('pelanggan', 0);
    }

    public function test_guest_cannot_access_admin_booking_routes(): void
    {
        $this->get(route('admin.booking'))->assertRedirect(route('login'));
        $this->get(route('admin.booking.create'))->assertRedirect(route('login'));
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
}
