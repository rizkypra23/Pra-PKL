<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kunjungan extends Model
{
    protected $table = 'kunjungan';

    protected $fillable = [
        'siswa_id',
        'obat_id',
        'tanggal_kunjungan',
        'keluhan',
        'jumlah_obat',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kunjungan' => 'date',
            'jumlah_obat' => 'integer',
        ];
    }

    /**
     * Setiap kunjungan terhubung dengan satu siswa (N : 1).
     */
    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    /**
     * Setiap kunjungan terhubung dengan satu obat (N : 1).
     */
    public function obat(): BelongsTo
    {
        return $this->belongsTo(Obat::class, 'obat_id')->withTrashed();
    }
}
