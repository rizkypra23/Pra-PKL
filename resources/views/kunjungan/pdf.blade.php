<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kunjungan UKS</title>
    <style>
        body { font-family: Arial, sans-serif; color: #111827; padding: 24px; font-size: 13px; }
        .header { text-align: center; border-bottom: 2px solid #b91c1c; padding-bottom: 12px; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 20px; color: #b91c1c; }
        .header p { margin: 4px 0 0; color: #4b5563; }
        .toolbar { margin-bottom: 16px; display: flex; justify-content: flex-end; gap: 8px; }
        .btn { padding: 8px 14px; background: #b91c1c; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #cbd5e1; padding: 8px 10px; text-align: left; }
        th { background: #f1f5f9; }
        @media print { .toolbar { display: none; } body { padding: 0; } }
    </style>
</head>
<body>
    <div class="toolbar">
        <button class="btn" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <div class="header">
        <h1>LAPORAN KUNJUNGAN UNIT KESEHATAN SEKOLAH (UKS)</h1>
        <p>Dicetak pada: {{ now()->format('d/m/Y H:i') }} WITA</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Keluhan</th>
                <th>Obat Diberikan</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kunjungan as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->tanggal_kunjungan->format('d/m/Y') }}</td>
                    <td>{{ $item->siswa->nama }}</td>
                    <td>{{ $item->siswa->kelas }}</td>
                    <td>{{ $item->keluhan }}</td>
                    <td>{{ $item->obat->nama_obat }}</td>
                    <td>{{ $item->jumlah_obat }} {{ $item->obat->satuan }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;">Tidak ada data kunjungan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>

