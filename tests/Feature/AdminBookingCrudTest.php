<?php

namespace Tests\Feature;

use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminBookingCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_bookings_and_create_form(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('admin.booking'))
            ->assertOk()
            ->assertSee('Incoming Bookings')
            ->assertSee('Add Client Booking');

        $this->get(route('admin.booking.create'))
            ->assertOk()
            ->assertSee('name="nama"', false)
            ->assertSee('name="email"', false)
            ->assertSee('name="paket_desain"', false)
            ->assertSee('name="catatan_proyek"', false);
    }

    public function test_admin_can_create_booking_with_pending_status(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->post(route('admin.booking.store'), [
            'nama' => 'Ari Client',
            'email' => 'ari@example.com',
            'paket_desain' => 'Branding',
            'catatan_proyek' => 'Logo and visual identity package',
        ]);

        $response->assertRedirect(route('admin.booking'));
        $this->assertDatabaseHas('pelanggan', [
            'nama' => 'Ari Client',
            'email' => 'ari@example.com',
            'paket_desain' => 'Branding',
            'status' => 'Pending',
        ]);
    }

    public function test_admin_can_update_and_delete_booking(): void
    {
        $this->actingAs(User::factory()->create());
        $booking = Pelanggan::create([
            'nama' => 'Ari Client',
            'email' => 'ari@example.com',
            'paket_desain' => 'Branding',
            'catatan_proyek' => 'Initial notes',
            'status' => 'Pending',
        ]);

        $this->get(route('admin.booking.edit', $booking))->assertOk();

        $this->put(route('admin.booking.update', $booking), [
            'nama' => 'Ari Client Updated',
            'email' => 'ari.updated@example.com',
            'paket_desain' => 'UI/UX',
            'catatan_proyek' => 'Updated project notes',
            'status' => 'On Progress',
        ])->assertRedirect(route('admin.booking'));

        $this->assertDatabaseHas('pelanggan', [
            'id' => $booking->id,
            'nama' => 'Ari Client Updated',
            'status' => 'On Progress',
        ]);

        $this->delete(route('admin.booking.destroy', $booking))
            ->assertRedirect(route('admin.booking'));

        $this->assertDatabaseMissing('pelanggan', ['id' => $booking->id]);
    }

    public function test_booking_input_is_validated(): void
    {
        $this->actingAs(User::factory()->create());

        $this->from(route('admin.booking.create'))
            ->post(route('admin.booking.store'), [
                'nama' => '',
                'email' => 'not-an-email',
                'paket_desain' => '',
                'catatan_proyek' => '',
            ])
            ->assertSessionHasErrors(['nama', 'email', 'paket_desain', 'catatan_proyek']);

        $this->assertDatabaseCount('pelanggan', 0);
    }

    public function test_guest_cannot_access_admin_booking_routes(): void
    {
        $this->get(route('admin.booking'))->assertRedirect(route('login'));
        $this->get(route('admin.booking.create'))->assertRedirect(route('login'));
    }
}
