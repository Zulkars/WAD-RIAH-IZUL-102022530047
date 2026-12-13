<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MobilController extends Controller
{
    // Menampilkan semua mobil, pencarian, dan filter status
    public function index(Request $request)
    {
        $query = Mobil::query();

        // Pencarian berdasarkan nama, merek, atau nomor polisi
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama_mobil', 'like', "%{$search}%")
                    ->orWhere('merek', 'like', "%{$search}%")
                    ->orWhere('nomor_polisi', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan status mobil
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $mobils = $query->latest()->get();

        return view('armada.index', compact('mobils'));
    }

    // Menampilkan form tambah mobil
    public function create()
    {
        return view('armada.create');
    }

    // Menyimpan mobil baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_mobil' => 'required|string|max:255',
            'merek' => 'required|string|max:255',
            'nomor_polisi' => 'required|string|max:20|unique:mobils,nomor_polisi',
            'tahun' => 'required|integer|min:1990|max:' . date('Y'),
            'transmisi' => 'required|in:Manual,Automatic',
            'kapasitas' => 'required|integer|min:1',
            'harga_per_hari' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:Tersedia,Disewa',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')
                ->store('mobil', 'public');
        }

        Mobil::create($validated);

        return redirect()->route('armada.index')
            ->with('success', 'Mobil berhasil ditambahkan!');
    }

    // Menampilkan detail mobil
    public function show(Mobil $mobil)
    {
        return view('armada.show', compact('mobil'));
    }

    // Menampilkan form edit
    public function edit(Mobil $mobil)
    {
        return view('armada.edit', compact('mobil'));
    }

    // Memperbarui data mobil
    public function update(Request $request, Mobil $mobil)
    {
        $validated = $request->validate([
            'nama_mobil' => 'required|string|max:255',
            'merek' => 'required|string|max:255',
            'nomor_polisi' => 'required|string|max:20|unique:mobils,nomor_polisi,' . $mobil->id,
            'tahun' => 'required|integer|min:1990|max:' . date('Y'),
            'transmisi' => 'required|in:Manual,Automatic',
            'kapasitas' => 'required|integer|min:1',
            'harga_per_hari' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:Tersedia,Disewa',
        ]);

        if ($request->hasFile('foto')) {
            if ($mobil->foto) {
                Storage::disk('public')->delete($mobil->foto);
            }

            $validated['foto'] = $request->file('foto')
                ->store('mobil', 'public');
        }

        $mobil->update($validated);

        return redirect()->route('armada.index')
            ->with('success', 'Data mobil berhasil diperbarui!');
    }

    // Menghapus mobil
    public function destroy(Mobil $mobil)
    {
        if ($mobil->foto) {
            Storage::disk('public')->delete($mobil->foto);
        }

        $mobil->delete();

        return redirect()->route('armada.index')
            ->with('success', 'Mobil berhasil dihapus!');
    }
}
