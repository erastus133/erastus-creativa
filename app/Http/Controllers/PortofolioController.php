<?php

namespace App\Http\Controllers;

use App\Models\layanan as Layanan;
use App\Models\Portofolio;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class PortofolioController extends Controller
{
    private function rules(bool $isUpdate = false): array
    {
        return [
            'judul' => ['required', 'string', 'max:255'],
            'kategori' => ['required', Rule::in(Portofolio::KATEGORI)],
            'deskripsi' => ['required', 'string'],
            'layanan_id' => ['required', 'exists:layanan,id'],
            'gambar' => [$isUpdate ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'klien' => ['nullable', 'string', 'max:255'],
            'tahun' => ['nullable', 'integer', 'min:1990', 'max:'.date('Y')],
        ];
    }

    public function index(): View
    {
        try {
            return view('admin.portofolio.portofolio', [
                'portofolios' => Portofolio::query()->with('layanan')->latest()->get(),
            ]);
        } catch (Throwable $e) {
            Log::error('Gagal memuat portofolio: '.$e->getMessage());
            session()->now('error', 'Data portofolio gagal dimuat. Silakan coba lagi.');

            return view('admin.portofolio.portofolio', ['portofolios' => collect()]);
        }
    }

    public function create(): View
    {
        return view('admin.portofolio.create', [
            'portofolio' => new Portofolio,
            'portofolios' => collect(),
            'layanans' => $this->layanans(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $path = null;

        try {
            $validated['gambar'] = $path = $request->file('gambar')->store('portofolio', 'public');

            Portofolio::create($validated);

            return redirect()->route('admin.portofolio.index')
                ->with('success', 'Portofolio berhasil ditambahkan.');
        } catch (Throwable $e) {
            if ($path) {
                Storage::disk('public')->delete($path); // rollback file
            }
            Log::error('Gagal menyimpan portofolio: '.$e->getMessage());

            return back()->withInput()->with('error', 'Portofolio gagal disimpan. Silakan coba lagi.');
        }
    }

    public function edit(Portofolio $portofolio): View
    {
        return view('admin.portofolio.edit', [
            'portofolio' => $portofolio,
            'portofolios' => collect(),
            'layanans' => $this->layanans(),
        ]);
    }

    private function layanans(): Collection
    {
        return Layanan::query()
            ->orderBy('nama_layanan')
            ->get(['id', 'nama_layanan', 'status']);
    }

    public function update(Request $request, Portofolio $portofolio): RedirectResponse
    {
        $validated = $request->validate($this->rules(true));
        $oldPath = $portofolio->gambar;
        $newPath = null;

        try {
            if ($request->hasFile('gambar')) {
                $validated['gambar'] = $newPath = $request->file('gambar')->store('portofolio', 'public');
            }

            $portofolio->update($validated);

            if ($newPath) {
                Storage::disk('public')->delete($oldPath);
            }

            return redirect()->route('admin.portofolio.index')
                ->with('success', 'Portofolio berhasil diperbarui.');
        } catch (Throwable $e) {
            if ($newPath) {
                Storage::disk('public')->delete($newPath);
            }
            Log::error('Gagal memperbarui portofolio: '.$e->getMessage());

            return back()->withInput()->with('error', 'Portofolio gagal diperbarui. Silakan coba lagi.');
        }
    }

    public function destroy(Portofolio $portofolio): RedirectResponse
    {
        try {
            $path = $portofolio->gambar;

            $portofolio->delete();
            Storage::disk('public')->delete($path);

            return redirect()->route('admin.portofolio.index')
                ->with('success', 'Portofolio berhasil dihapus.');
        } catch (Throwable $e) {
            Log::error('Gagal menghapus portofolio: '.$e->getMessage());

            return back()->with('error', 'Portofolio gagal dihapus. Silakan coba lagi.');
        }
    }
}
