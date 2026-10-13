<?php

namespace App\Http\Controllers;

use App\Models\Portofolio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PortofolioController extends Controller
{
    public function index(): View
    {
        return view('admin.portofolio.portofolio', [
            'portofolios' => Portofolio::latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.portofolio.create', [
            'portofolio' => new Portofolio,
            'portofolios' => collect(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules(gambarRequired: true));

        $validated['gambar'] = $request->file('gambar')->store('portofolio', 'public');

        Portofolio::create($validated);

        return redirect()->route('admin.portofolio.index')->with('success', 'Portofolio berhasil ditambahkan.');
    }

    public function edit(Portofolio $portofolio): View
    {
        return view('admin.portofolio.edit', [
            'portofolio' => $portofolio,
            'portofolios' => collect(),
        ]);
    }

    public function update(Request $request, Portofolio $portofolio): RedirectResponse
    {
        $validated = $request->validate($this->rules(gambarRequired: false));

        if ($request->hasFile('gambar')) {
            Storage::disk('public')->delete($portofolio->gambar);
            $validated['gambar'] = $request->file('gambar')->store('portofolio', 'public');
        } else {
            unset($validated['gambar']);
        }

        $portofolio->update($validated);

        return redirect()->route('admin.portofolio.index')->with('success', 'Portofolio berhasil diperbarui.');
    }

    public function destroy(Portofolio $portofolio): RedirectResponse
    {
        Storage::disk('public')->delete($portofolio->gambar);
        $portofolio->delete();

        return redirect()->route('admin.portofolio.index')->with('success', 'Portofolio berhasil dihapus.');
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function rules(bool $gambarRequired): array
    {
        return [
            'judul' => ['required', 'string', 'max:255'],
            'kategori' => ['required', Rule::in(Portofolio::KATEGORI)],
            'deskripsi' => ['required', 'string'],
            'gambar' => [$gambarRequired ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'klien' => ['nullable', 'string', 'max:255'],
            'tahun' => ['nullable', 'integer', 'min:2000', 'max:'.((int) date('Y') + 1)],
        ];
    }
}
