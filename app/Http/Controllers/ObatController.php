<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ObatController extends Controller
{
    public function index(Request $request): View
    {
        $query = Obat::withCount('kunjungan');

        if ($request->filled('q')) {
            $search = $request->string('q')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('nama_obat', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%")
                    ->orWhere('satuan', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->string('kategori')->toString());
        }

        if ($request->filled('status_stok')) {
            match ($request->string('status_stok')->toString()) {
                'habis' => $query->where('jumlah_stok', 0),
                'menipis' => $query->whereBetween('jumlah_stok', [1, 10]),
                'aman' => $query->where('jumlah_stok', '>', 10),
                default => null,
            };
        }

        $obat = $query->orderBy('nama_obat')->paginate(10)->withQueryString();
        $kategoriList = Obat::select('kategori')->distinct()->orderBy('kategori')->pluck('kategori');

        return view('obat.index', compact('obat', 'kategoriList'));
    }

    public function create(): View
    {
        return view('obat.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_obat' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'string', 'max:80'],
            'jumlah_stok' => ['required', 'integer', 'min:0'],
            'satuan' => ['required', 'string', 'max:30'],
            'tanggal_kadaluarsa' => ['required', 'date'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'nama_obat.required' => 'Nama obat / perlengkapan wajib diisi.',
            'kategori.required' => 'Kategori obat wajib diisi.',
            'jumlah_stok.required' => 'Jumlah stok wajib diisi.',
            'jumlah_stok.integer' => 'Jumlah stok harus berupa angka.',
            'jumlah_stok.min' => 'Jumlah stok tidak boleh kurang dari 0.',
            'satuan.required' => 'Satuan wajib diisi.',
            'tanggal_kadaluarsa.required' => 'Tanggal kadaluarsa wajib diisi.',
            'tanggal_kadaluarsa.date' => 'Format tanggal kadaluarsa tidak valid.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format foto harus jpg, jpeg, png, atau webp.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('obat', 'public');
        }

        Obat::create($validated);

        return redirect()->route('obat.index')
            ->with('success', 'Data obat berhasil ditambahkan.');
    }

    public function show(Obat $obat): View
    {
        $obat->load(['kunjungan' => function ($q) {
            $q->with('siswa')->latest('tanggal_kunjungan')->latest('id');
        }]);

        return view('obat.show', compact('obat'));
    }

    public function edit(Obat $obat): View
    {
        return view('obat.edit', compact('obat'));
    }

    public function update(Request $request, Obat $obat): RedirectResponse
    {
        $validated = $request->validate([
            'nama_obat' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'string', 'max:80'],
            'jumlah_stok' => ['required', 'integer', 'min:0'],
            'satuan' => ['required', 'string', 'max:30'],
            'tanggal_kadaluarsa' => ['required', 'date'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'nama_obat.required' => 'Nama obat / perlengkapan wajib diisi.',
            'kategori.required' => 'Kategori obat wajib diisi.',
            'jumlah_stok.required' => 'Jumlah stok wajib diisi.',
            'jumlah_stok.integer' => 'Jumlah stok harus berupa angka.',
            'jumlah_stok.min' => 'Jumlah stok tidak boleh kurang dari 0.',
            'satuan.required' => 'Satuan wajib diisi.',
            'tanggal_kadaluarsa.required' => 'Tanggal kadaluarsa wajib diisi.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        if ($request->hasFile('foto')) {
            if ($obat->foto) {
                Storage::disk('public')->delete($obat->foto);
            }
            $validated['foto'] = $request->file('foto')->store('obat', 'public');
        }

        $obat->update($validated);

        return redirect()->route('obat.index')
            ->with('success', 'Data obat berhasil diperbarui.');
    }

    public function destroy(Obat $obat): RedirectResponse
    {
        if ($obat->foto) {
            Storage::disk('public')->delete($obat->foto);
        }

        $obat->delete();

        return redirect()->route('obat.index')
            ->with('success', 'Data obat berhasil dihapus.');
    }
}

