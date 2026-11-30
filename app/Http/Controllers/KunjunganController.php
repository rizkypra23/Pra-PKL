<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class KunjunganController extends Controller
{
    private function filteredQuery(Request $request): Builder
    {
        $query = Kunjungan::with(['siswa', 'obat']);

        if ($request->filled('q')) {
            $search = $request->string('q')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('keluhan', 'like', "%{$search}%")
                    ->orWhereHas('siswa', function ($sq) use ($search) {
                        $sq->where('nama', 'like', "%{$search}%")
                            ->orWhere('kelas', 'like', "%{$search}%");
                    })
                    ->orWhereHas('obat', function ($oq) use ($search) {
                        $oq->where('nama_obat', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('siswa_id')) {
            $query->where('siswa_id', $request->integer('siswa_id'));
        }

        if ($request->filled('obat_id')) {
            $query->where('obat_id', $request->integer('obat_id'));
        }

        if ($request->filled('dari_tanggal')) {
            $query->whereDate('tanggal_kunjungan', '>=', $request->string('dari_tanggal')->toString());
        }

        if ($request->filled('sampai_tanggal')) {
            $query->whereDate('tanggal_kunjungan', '<=', $request->string('sampai_tanggal')->toString());
        }

        return $query->latest('tanggal_kunjungan')->latest('id');
    }

    public function index(Request $request): View
    {
        $kunjungan = $this->filteredQuery($request)->paginate(10)->withQueryString();
        $siswaList = Siswa::orderBy('nama')->get();
        $obatList = Obat::withTrashed()->orderBy('nama_obat')->get();

        return view('kunjungan.index', compact('kunjungan', 'siswaList', 'obatList'));
    }

    public function create(): View
    {
        $siswaList = Siswa::orderBy('nama')->get();
        $obatList = Obat::orderBy('nama_obat')->get();

        return view('kunjungan.create', compact('siswaList', 'obatList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'siswa_nama' => ['required', 'string', 'max:100'],
            'obat_id' => ['required', 'exists:obat,id'],
            'tanggal_kunjungan' => ['required', 'date'],
            'keluhan' => ['required', 'string', 'max:1000'],
            'jumlah_obat' => ['required', 'integer', 'min:1'],
        ], [
            'siswa_nama.required' => 'Nama siswa wajib diisi.',
            'siswa_nama.max' => 'Nama siswa maksimal 100 karakter.',
            'obat_id.required' => 'Obat wajib dipilih.',
            'obat_id.exists' => 'Data obat tidak ditemukan.',
            'tanggal_kunjungan.required' => 'Tanggal kunjungan wajib diisi.',
            'tanggal_kunjungan.date' => 'Format tanggal kunjungan tidak valid.',
            'keluhan.required' => 'Keluhan siswa wajib diisi.',
            'jumlah_obat.required' => 'Jumlah obat wajib diisi.',
            'jumlah_obat.integer' => 'Jumlah obat harus berupa angka.',
            'jumlah_obat.min' => 'Jumlah obat minimal 1.',
        ]);

        $siswaMatches = Siswa::query()
            ->whereRaw('LOWER(nama) = ?', [mb_strtolower(trim($validated['siswa_nama']))])
            ->get(['id']);

        if ($siswaMatches->count() !== 1) {
            throw ValidationException::withMessages([
                'siswa_nama' => $siswaMatches->isEmpty()
                    ? 'Nama siswa tidak ditemukan. Pastikan siswa sudah terdaftar.'
                    : 'Ada lebih dari satu siswa dengan nama tersebut. Gunakan nama siswa yang unik.',
            ]);
        }

        $validated['siswa_id'] = $siswaMatches->first()->id;
        unset($validated['siswa_nama']);

        DB::transaction(function () use ($validated) {
            $obat = Obat::lockForUpdate()->findOrFail($validated['obat_id']);

            if ($obat->jumlah_stok < $validated['jumlah_obat']) {
                throw ValidationException::withMessages([
                    'jumlah_obat' => "Stok {$obat->nama_obat} tidak mencukupi (tersedia: {$obat->jumlah_stok} {$obat->satuan}).",
                ]);
            }

            $obat->decrement('jumlah_stok', $validated['jumlah_obat']);
            Kunjungan::create($validated);
        });

        return redirect()->route('kunjungan.index')
            ->with('success', 'Data kunjungan berhasil dicatat dan stok obat telah diperbarui.');
    }

    public function show(Kunjungan $kunjungan): View
    {
        $kunjungan->load(['siswa', 'obat']);

        return view('kunjungan.show', compact('kunjungan'));
    }

    public function edit(Kunjungan $kunjungan): View
    {
        $siswaList = Siswa::orderBy('nama')->get();
        $obatList = Obat::orderBy('nama_obat')->get();

        if ($kunjungan->obat && $kunjungan->obat->trashed()) {
            $obatList->push($kunjungan->obat);
        }

        return view('kunjungan.edit', compact('kunjungan', 'siswaList', 'obatList'));
    }

    public function update(Request $request, Kunjungan $kunjungan): RedirectResponse
    {
        $validated = $request->validate([
            'siswa_id' => ['required', 'exists:siswa,id'],
            'obat_id' => ['required', 'exists:obat,id'],
            'tanggal_kunjungan' => ['required', 'date'],
            'keluhan' => ['required', 'string', 'max:1000'],
            'jumlah_obat' => ['required', 'integer', 'min:1'],
        ], [
            'siswa_id.required' => 'Siswa wajib dipilih.',
            'obat_id.required' => 'Obat wajib dipilih.',
            'tanggal_kunjungan.required' => 'Tanggal kunjungan wajib diisi.',
            'keluhan.required' => 'Keluhan siswa wajib diisi.',
            'jumlah_obat.required' => 'Jumlah obat wajib diisi.',
            'jumlah_obat.min' => 'Jumlah obat minimal 1.',
        ]);

        DB::transaction(function () use ($validated, $kunjungan) {
            $oldObat = Obat::withTrashed()->lockForUpdate()->findOrFail($kunjungan->obat_id);
            $oldObat->increment('jumlah_stok', $kunjungan->jumlah_obat);

            $newObat = Obat::withTrashed()->lockForUpdate()->findOrFail($validated['obat_id']);
            if ($newObat->jumlah_stok < $validated['jumlah_obat']) {
                throw ValidationException::withMessages([
                    'jumlah_obat' => "Stok {$newObat->nama_obat} tidak mencukupi (tersedia: {$newObat->jumlah_stok} {$newObat->satuan}).",
                ]);
            }

            $newObat->decrement('jumlah_stok', $validated['jumlah_obat']);
            $kunjungan->update($validated);
        });

        return redirect()->route('kunjungan.index')
            ->with('success', 'Data kunjungan berhasil diperbarui.');
    }

    public function destroy(Kunjungan $kunjungan): RedirectResponse
    {
        DB::transaction(function () use ($kunjungan) {
            $obat = Obat::withTrashed()->lockForUpdate()->find($kunjungan->obat_id);
            if ($obat) {
                $obat->increment('jumlah_stok', $kunjungan->jumlah_obat);
            }
            $kunjungan->delete();
        });

        return redirect()->route('kunjungan.index')
            ->with('success', 'Data kunjungan dihapus dan stok obat telah dikembalikan.');
    }

    public function exportExcel(Request $request): StreamedResponse
    {
        $rows = $this->filteredQuery($request)->get();
        $filename = 'laporan-kunjungan-uks-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for Excel compatibility
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['No', 'Tanggal Kunjungan', 'Nama Siswa', 'Kelas', 'Jurusan', 'Keluhan', 'Obat Diberikan', 'Jumlah', 'Satuan']);

            foreach ($rows as $index => $row) {
                fputcsv($handle, [
                    $index + 1,
                    $row->tanggal_kunjungan->format('Y-m-d'),
                    $row->siswa->nama ?? '-',
                    $row->siswa->kelas ?? '-',
                    $row->siswa->jurusan ?? '-',
                    $row->keluhan,
                    $row->obat->nama_obat ?? '-',
                    $row->jumlah_obat,
                    $row->obat->satuan ?? '-',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportPdf(Request $request): View
    {
        $kunjungan = $this->filteredQuery($request)->get();

        return view('kunjungan.pdf', compact('kunjungan'));
    }
}
