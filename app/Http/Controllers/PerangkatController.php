<?php

namespace App\Http\Controllers;

use App\Http\Requests\PerangkatRequest;
use App\Models\Perangkat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PerangkatController extends Controller
{
    public function index(Request $request): View
    {
        $perangkat = Perangkat::query()
            ->cari($request->string('q')->toString())
            ->when($request->filled('kategori'), fn ($q) => $q->where('kategori', $request->input('kategori')))
            ->when($request->filled('kondisi'), fn ($q) => $q->where('kondisi', $request->input('kondisi')))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('perangkat.index', [
            'perangkat' => $perangkat,
            'ringkasan' => [
                'total' => Perangkat::count(),
                'baik' => Perangkat::where('kondisi', 'baik')->count(),
                'rusak' => Perangkat::whereIn('kondisi', ['rusak_ringan', 'rusak_berat'])->count(),
                'nilai' => (float) Perangkat::sum('harga'),
            ],
            'kategori' => Perangkat::KATEGORI,
            'kondisi' => Perangkat::KONDISI,
        ]);
    }

    public function create(): View
    {
        return view('perangkat.create', [
            'kategori' => Perangkat::KATEGORI,
            'kondisi' => Perangkat::KONDISI,
        ]);
    }

    public function store(PerangkatRequest $request): RedirectResponse
    {
        $perangkat = Perangkat::create($request->validated());

        return redirect()
            ->route('perangkat.show', $perangkat)
            ->with('status', 'Perangkat "'.$perangkat->nama.'" berhasil ditambahkan.');
    }

    public function show(Perangkat $perangkat): View
    {
        return view('perangkat.show', ['perangkat' => $perangkat]);
    }

    public function edit(Perangkat $perangkat): View
    {
        return view('perangkat.edit', [
            'perangkat' => $perangkat,
            'kategori' => Perangkat::KATEGORI,
            'kondisi' => Perangkat::KONDISI,
        ]);
    }

    public function update(PerangkatRequest $request, Perangkat $perangkat): RedirectResponse
    {
        $perangkat->update($request->validated());

        return redirect()
            ->route('perangkat.show', $perangkat)
            ->with('status', 'Perangkat "'.$perangkat->nama.'" berhasil diperbarui.');
    }

    public function destroy(Perangkat $perangkat): RedirectResponse
    {
        $nama = $perangkat->nama;
        $perangkat->delete();

        return redirect()
            ->route('perangkat.index')
            ->with('status', 'Perangkat "'.$nama.'" berhasil dihapus.');
    }
}
