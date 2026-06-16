<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TemplateSurat;
use Illuminate\Http\Request;

class TemplateSuratController extends Controller
{
    /**
     * Tampilkan daftar template surat.
     */
    public function index()
    {
        $templates = TemplateSurat::latest('dibuat_pada')->paginate(10);
        return view('admin.template-surat.index', compact('templates'));
    }

    /**
     * Tampilkan form untuk membuat template baru.
     */
    public function create()
    {
        return view('admin.template-surat.create');
    }

    /**
     * Simpan template baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'jenis_surat' => 'required|string|max:100|unique:template_surat,jenis_surat',
            'isi_template' => 'required|string',
        ]);

        TemplateSurat::create([
            'jenis_surat' => $request->jenis_surat,
            'isi_template' => $request->isi_template,
            'dibuat_pada' => now(),
        ]);

        return redirect()->route('admin.template-surat.index')
            ->with('success', 'Template surat berhasil dibuat!');
    }

    /**
     * Tampilkan detail template.
     */
    public function show(TemplateSurat $templateSurat)
    {
        return view('admin.template-surat.show', compact('templateSurat'));
    }

    /**
     * Tampilkan form untuk edit template.
     */
    public function edit(TemplateSurat $templateSurat)
    {
        return view('admin.template-surat.edit', compact('templateSurat'));
    }

    /**
     * Update template.
     */
    public function update(Request $request, TemplateSurat $templateSurat)
    {
        $request->validate([
            'jenis_surat' => 'required|string|max:100|unique:template_surat,jenis_surat,' . $templateSurat->id,
            'isi_template' => 'required|string',
        ]);

        $templateSurat->update([
            'jenis_surat' => $request->jenis_surat,
            'isi_template' => $request->isi_template,
        ]);

        return redirect()->route('admin.template-surat.index')
            ->with('success', 'Template surat berhasil diperbarui!');
    }

    /**
     * Hapus template.
     */
    public function destroy(TemplateSurat $templateSurat)
    {
        // Cek apakah template sedang digunakan
        $suratCount = \App\Models\Surat::where('jenis_surat', $templateSurat->jenis_surat)->count();
        
        if ($suratCount > 0) {
            return redirect()->route('admin.template-surat.index')
                ->with('error', 'Template tidak dapat dihapus karena masih digunakan oleh ' . $suratCount . ' surat!');
        }

        $templateSurat->delete();
        return redirect()->route('admin.template-surat.index')
            ->with('success', 'Template surat berhasil dihapus!');
    }

    /**
     * Preview template.
     */
    public function preview(TemplateSurat $templateSurat)
    {
        // Data dummy untuk preview
        $dummyData = [
            '[NAMA_PEMOHON]' => 'John Doe',
            '[NIK]' => '1234567890123456',
            '[ALAMAT]' => 'Jl. Contoh No. 123, Nagari Barung Barung Belantai Selatan',
            '[KETERANGAN_TAMBAHAN]' => 'Untuk keperluan administrasi',
            '[TANGGAL SURAT]' => now()->format('d F Y'),
            '[NOMOR SURAT]' => 'SKM/001/' . date('Y'),
            '[NAMA WALI NAGARI]' => 'Wali Nagari Hendro Wardani S.Or',
            '[NAMA KECAMATAN]' => 'Nama Kecamatan',
            '[NAMA KABUPATEN]' => 'Nama Kabupaten',
            '[TANGGAL BERLAKU]' => now()->addMonths(6)->format('d F Y'),
        ];

        $previewContent = str_replace(array_keys($dummyData), array_values($dummyData), $templateSurat->isi_template);
        
        return view('admin.template-surat.preview', compact('templateSurat', 'previewContent'));
    }
}
