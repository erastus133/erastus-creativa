<?php

namespace App\Http\Controllers;

use Illuminate\Database\Query\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
        ]);
        $search = trim($validated['search'] ?? '');

        $query = DB::table('pelanggan')
            ->leftJoin('layanan', 'pelanggan.layanan_id', '=', 'layanan.id')
            ->select('pelanggan.*', 'layanan.nama_layanan');

        if ($search !== '') {
            $searchTerm = '%'.$search.'%';

            $query->where(function (Builder $query) use ($searchTerm): void {
                $query->where('pelanggan.nama', 'like', $searchTerm)
                    ->orWhere('pelanggan.email', 'like', $searchTerm)
                    ->orWhere('layanan.nama_layanan', 'like', $searchTerm)
                    ->orWhere('pelanggan.paket_desain', 'like', $searchTerm);
            });
        }

        $bookings = $query->orderByDesc('pelanggan.created_at')->get();

        return view('admin.booking.booking', [
            'bookings' => $bookings,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.booking.create', [
            'layanans' => $this->activeServices(),
            'bookings' => collect(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'layanan_id' => [
                'required',
                'integer',
                Rule::exists('layanan', 'id')->where('status', 'Aktif'),
            ],
            'catatan_proyek' => ['required', 'string'],
        ]);

        $serviceId = (int) $validated['layanan_id'];
        $serviceName = $this->activeServiceName($serviceId);
        $timestamp = now();

        DB::table('pelanggan')->insert([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'paket_desain' => $serviceName,
            'layanan_id' => $serviceId,
            'catatan_proyek' => $validated['catatan_proyek'],
            'status' => 'Pending',
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ]);

        return redirect()->route('admin.booking')->with('success', 'Booking pelanggan berhasil ditambahkan.');
    }

    public function edit(int $booking): View
    {
        $bookingRecord = DB::table('pelanggan')
            ->leftJoin('layanan', 'pelanggan.layanan_id', '=', 'layanan.id')
            ->select('pelanggan.*', 'layanan.nama_layanan')
            ->where('pelanggan.id', $booking)
            ->first();

        abort_if($bookingRecord === null, 404);

        return view('admin.booking.edit', [
            'booking' => $bookingRecord,
            'layanans' => $this->activeServices(),
            'bookings' => collect(),
        ]);
    }

    public function update(Request $request, int $booking): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'layanan_id' => [
                'required',
                'integer',
                Rule::exists('layanan', 'id')->where('status', 'Aktif'),
            ],
            'catatan_proyek' => ['required', 'string'],
            'status' => ['required', 'in:Pending,On Progress,Completed'],
        ]);

        abort_unless(DB::table('pelanggan')->where('id', $booking)->exists(), 404);

        $serviceId = (int) $validated['layanan_id'];

        DB::table('pelanggan')
            ->where('id', $booking)
            ->update([
                'nama' => $validated['nama'],
                'email' => $validated['email'],
                'paket_desain' => $this->activeServiceName($serviceId),
                'layanan_id' => $serviceId,
                'catatan_proyek' => $validated['catatan_proyek'],
                'status' => $validated['status'],
                'updated_at' => now(),
            ]);

        return redirect()->route('admin.booking')->with('success', 'Data booking berhasil diperbarui.');
    }

    public function destroy(int $booking): RedirectResponse
    {
        $deleted = DB::table('pelanggan')->where('id', $booking)->delete();

        abort_if($deleted === 0, 404);

        return redirect()->route('admin.booking')->with('success', 'Data booking berhasil dihapus.');
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:Pending,On Progress,Completed'],
        ]);

        abort_unless(DB::table('pelanggan')->where('id', $id)->exists(), 404);

        DB::table('pelanggan')
            ->where('id', $id)
            ->update([
                'status' => $validated['status'],
                'updated_at' => now(),
            ]);

        return redirect()->route('admin.booking')->with('success', 'Status booking berhasil diperbarui.');
    }

    private function activeServices(): Collection
    {
        return DB::table('layanan')
            ->where('status', 'Aktif')
            ->orderBy('nama_layanan')
            ->get(['id', 'nama_layanan']);
    }

    private function activeServiceName(int $serviceId): string
    {
        $serviceName = DB::table('layanan')
            ->where('id', $serviceId)
            ->where('status', 'Aktif')
            ->value('nama_layanan');

        if (! is_string($serviceName)) {
            throw ValidationException::withMessages([
                'layanan_id' => 'Layanan yang dipilih sudah tidak tersedia.',
            ]);
        }

        return $serviceName;
    }
}
