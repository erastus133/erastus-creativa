<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(): View
    {
        $bookings = Pelanggan::latest()->get();

        return view('admin.booking.booking', ['bookings' => $bookings]);
    }

    public function create(): View
    {
        return view('admin.booking.create', [
            'booking' => new Pelanggan,
            'bookings' => collect(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'paket_desain' => ['required', 'string', 'max:255'],
            'catatan_proyek' => ['required', 'string'],
        ]);

        Pelanggan::create($validated + ['status' => 'Pending']);

        return redirect()->route('admin.booking')->with('success', 'Booking pelanggan berhasil ditambahkan.');
    }

    public function edit(Pelanggan $booking): View
    {
        return view('admin.booking.edit', [
            'booking' => $booking,
            'bookings' => collect(),
        ]);
    }

    public function update(Request $request, Pelanggan $booking): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'paket_desain' => ['required', 'string', 'max:255'],
            'catatan_proyek' => ['required', 'string'],
            'status' => ['required', 'in:Pending,On Progress,Completed'],
        ]);

        $booking->update($validated);

        return redirect()->route('admin.booking')->with('success', 'Data booking berhasil diperbarui.');
    }

    public function destroy(Pelanggan $booking): RedirectResponse
    {
        $booking->delete();

        return redirect()->route('admin.booking')->with('success', 'Data booking berhasil dihapus.');
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:Pending,On Progress,Completed'],
        ]);

        Pelanggan::findOrFail($id)->update($validated);

        return redirect()->route('admin.booking')->with('success', 'Status booking berhasil diperbarui.');
    }
}
