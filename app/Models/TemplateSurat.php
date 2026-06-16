<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TemplateSurat extends Model
{
    /**
     * Nama tabel yang digunakan oleh model.
     *
     * @var string
     */
    protected $table = 'template_surat';

    /**
     * Menentukan apakah model menggunakan timestamps default Laravel.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * Atribut yang dapat diisi secara massal.
     *
     * @var array<string>
     */
    protected $fillable = [
        'jenis_surat',
        'isi_template',
        'dibuat_pada',
    ];

    /**
     * Atribut yang harus di-cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'dibuat_pada' => 'datetime',
    ];

    /**
     * Relasi dengan model Surat berdasarkan jenis_surat.
     */
    public function surat(): HasMany
    {
        return $this->hasMany(Surat::class, 'jenis_surat', 'jenis_surat');
    }
}
