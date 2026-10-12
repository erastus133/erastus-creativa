<?php

namespace App\Http\Controllers;

use App\Models\layanan as Layanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LayananController extends Controller
{
    public function index(): View
    {
        return view('admin.layanan.layanan', [
            'layanans' => Layanan::latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.layanan.create', [
            'layanan' => new Layanan,
            'layanans' => collect(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_layanan' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'harga_mulai' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'in:Aktif,Nonaktif'],
        ]);

        Layanan::create($validated);

        return redirect()->route('admin.layanan.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Layanan $layanan): View
    {
        return view('admin.layanan.edit', [
            'layanan' => $layanan,
            'layanans' => collect(),
        ]);
    }

    public function update(Request $request, Layanan $layanan): RedirectResponse
    {
        $validated = $request->validate([
            'nama_layanan' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'harga_mulai' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'in:Aktif,Nonaktif'],
        ]);

        $layanan->update($validated);

        return redirect()->route('admin.layanan.index')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Layanan $layanan): RedirectResponse
    {
        $layanan->delete();

        return redirect()->route('admin.layanan.index')->with('success', 'Layanan berhasil dihapus.');
    }
}
