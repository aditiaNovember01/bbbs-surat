<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Surat extends Model
{
    /**
     * Nama tabel yang digunakan oleh model.
     *
     * @var string
     */
    protected $table = 'surat';

    /**
     * Atribut yang dapat diisi secara massal.
     *
     * @var array<string>
     */
    protected $fillable = [
        'id_pengguna',
        'warga_id',
        'nama_pemohon',
        'nik',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'status_perkawinan',
        'kewarganegaraan',
        'agama',
        'pekerjaan',
        'alamat',
        'jenis_surat',
        'keterangan_tambahan',
        'nomor_surat',
        'tanggal_berlaku',
        'file_surat',
    ];

    /**
     * Atribut yang harus di-cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'tanggal_lahir' => 'date',
        'tanggal_berlaku' => 'date',
    ];

    /**
     * Relasi dengan model User (pengguna yang mengajukan surat).
     */
    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_pengguna');
    }

    /**
     * Relasi dengan model Warga.
     */
    public function warga(): BelongsTo
    {
        return $this->belongsTo(Warga::class, 'warga_id');
    }

    /**
     * Relasi dengan model TemplateSurat berdasarkan jenis_surat.
     */
    public function template(): BelongsTo
    {
        return $this->belongsTo(TemplateSurat::class, 'jenis_surat', 'jenis_surat');
    }
}
