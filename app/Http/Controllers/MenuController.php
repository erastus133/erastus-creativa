<?php

namespace App\Http\Controllers;

use App\Models\layanan as Layanan;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;

class MenuController extends Controller
{
    public function index(): View
    {
        /** @var Collection<int, Layanan> $layanans */
        $layanans = Layanan::query()
            ->where('status', 'Aktif')
            ->with('portofolios')
            ->orderBy('nama_layanan')
            ->get();

        $portfolioColumns = collect([
            collect(),
            collect(),
            collect(),
            collect(),
        ]);
        $portfolioIndex = 0;

        foreach ($layanans as $layanan) {
            foreach ($layanan->portofolios as $portofolio) {
                $portfolioColumns[$portfolioIndex % 4]->push([
                    'layanan' => $layanan,
                    'portofolio' => $portofolio,
                ]);
                $portfolioIndex++;
            }
        }

        return view('menu', [
            'layanans' => $layanans,
            'portfolioColumns' => $portfolioColumns,
        ]);
    }

    public function adminIndex(): View
    {
        return view('admin.menu');
    }
}
