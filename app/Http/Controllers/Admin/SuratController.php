<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Surat;
use App\Models\Warga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SuratController extends Controller
{
    // ─────────────────────────────────────────────────────────────
    // Daftar semua jenis surat yang tersedia
    // ─────────────────────────────────────────────────────────────
    private function daftarJenisSurat(): array
    {
        return [
            'Surat Keterangan Tidak Mampu'          => 'Surat Keterangan Tidak Mampu',
            'Surat Keterangan Miskin'                => 'Surat Keterangan Miskin',
            'Surat Keterangan Domisili'              => 'Surat Keterangan Domisili',
            'Surat Keterangan Usaha'                 => 'Surat Keterangan Usaha',
            'Surat Keterangan Meninggal Dunia'       => 'Surat Keterangan Meninggal Dunia',
            'Surat Keterangan Kehilangan'            => 'Surat Keterangan Kehilangan',
            'Surat Keterangan Penghasilan'           => 'Surat Keterangan Penghasilan',
            'Surat Keterangan Penghasilan Orang Tua' => 'Surat Keterangan Penghasilan Orang Tua',
            'Surat Keterangan Ahli Waris'            => 'Surat Keterangan Ahli Waris',
            'Surat Keterangan Tidak Memiliki Rumah'  => 'Surat Keterangan Tidak Memiliki Rumah',
            'Surat Keterangan Kepemilikan Tanaman'   => 'Surat Keterangan Kepemilikan Tanaman',
        ];
    }

    // ─────────────────────────────────────────────────────────────
    // Map jenis surat → view template
    // ─────────────────────────────────────────────────────────────
    private function getTemplateView(string $jenisSurat): ?string
    {
        $map = [
            'Surat Keterangan Tidak Mampu'          => 'templates.surat-keterangan-tidak-mampu',
            'Surat Keterangan Miskin'                => 'templates.surat-keterangan-miskin',
            'Surat Keterangan Domisili'              => 'templates.surat-keterangan-domisili',
            'Surat Keterangan Usaha'                 => 'templates.surat-keterangan-usaha',
            'Surat Keterangan Meninggal Dunia'       => 'templates.surat-keterangan-meninggal-dunia',
            'Surat Keterangan Kehilangan'            => 'templates.surat-keterangan-kehilangan',
            'Surat Keterangan Penghasilan'           => 'templates.surat-keterangan-penghasilan',
            'Surat Keterangan Penghasilan Orang Tua' => 'templates.surat-keterangan-penghasilan-orang-tua',
            'Surat Keterangan Ahli Waris'            => 'templates.surat-keterangan-ahli-waris',
            'Surat Keterangan Tidak Memiliki Rumah'  => 'templates.surat-keterangan-tidak-memiliki-rumah',
            'Surat Keterangan Kepemilikan Tanaman'   => 'templates.surat-keterangan-kepemilikan-tanaman',
        ];

        return $map[$jenisSurat] ?? null;
    }

    // ─────────────────────────────────────────────────────────────
    // Map jenis surat → kode untuk nomor surat
    // Format: 140/[urut]/WN.BBBS/[kode]/[bulanRomawi]-[tahun]
    // ─────────────────────────────────────────────────────────────
    private function getKodeNomor(string $jenisSurat): string
    {
        $map = [
            'Surat Keterangan Tidak Mampu'          => 'SKTM',
            'Surat Keterangan Miskin'                => 'SKM',
            'Surat Keterangan Domisili'              => 'SKD',
            'Surat Keterangan Usaha'                 => 'SKU',
            'Surat Keterangan Meninggal Dunia'       => 'SKMD',
            'Surat Keterangan Kehilangan'            => 'SKK',
            'Surat Keterangan Penghasilan'           => 'SKP',
            'Surat Keterangan Penghasilan Orang Tua' => 'SKPOT',
            'Surat Keterangan Ahli Waris'            => 'SKAW',
            'Surat Keterangan Tidak Memiliki Rumah'  => 'SKTR',
            'Surat Keterangan Kepemilikan Tanaman'   => 'SKKT',
        ];

        return $map[$jenisSurat] ?? 'SK';
    }

    // ─────────────────────────────────────────────────────────────
    // Generate nomor surat format resmi nagari
    // ─────────────────────────────────────────────────────────────
    private function generateNomorSurat(Surat $surat): string
    {
        $bulanRomawi = [
            1=>'I',2=>'II',3=>'III',4=>'IV',5=>'V',6=>'VI',
            7=>'VII',8=>'VIII',9=>'IX',10=>'X',11=>'XI',12=>'XII',
        ];

        $bulan  = $bulanRomawi[now()->month];
        $tahun  = now()->year;
        $kode   = $this->getKodeNomor($surat->jenis_surat);

        // Hitung urutan surat jenis yang sama di tahun ini
        $urut = Surat::whereYear('created_at', $tahun)
            ->where('jenis_surat', $surat->jenis_surat)
            ->where('id', '<=', $surat->id)
            ->count();

        return '140/' . str_pad($urut, 2, '0', STR_PAD_LEFT)
            . '/WN.BBBS/' . $kode . '/' . $bulan . '-' . $tahun;
    }

    // ─────────────────────────────────────────────────────────────
    // Siapkan data untuk template surat
    // ─────────────────────────────────────────────────────────────
    private function prepareTemplateData(Surat $surat): array
    {
        $nomorSurat = $surat->nomor_surat ?: $this->generateNomorSurat($surat);

        return [
            'surat' => (object) [
                'id'               => $surat->id,
                'nama_pemohon'     => $surat->nama_pemohon,
                'nik'              => $surat->nik ?: '-',
                'tempat_lahir'     => $surat->tempat_lahir ?: '-',
                'tanggal_lahir'    => $surat->tanggal_lahir
                                        ? $surat->tanggal_lahir->format('d-m-Y') : '-',
                'jenis_kelamin'    => $surat->jenis_kelamin ?: '-',
                'status_perkawinan'=> $surat->status_perkawinan ?: '-',
                'kewarganegaraan'  => $surat->kewarganegaraan ?: 'WNI',
                'agama'            => $surat->agama ?: 'Islam',
                'pekerjaan'        => $surat->pekerjaan ?: '-',
                'alamat'           => $surat->alamat,
                'keterangan_tambahan' => $surat->keterangan_tambahan,
                'nomor_surat'      => $nomorSurat,
                'tanggal_surat'    => $surat->created_at->translatedFormat('d F Y'),
                'tanggal_berlaku'  => $surat->tanggal_berlaku
                                        ? $surat->tanggal_berlaku->translatedFormat('d F Y')
                                        : $surat->created_at->addMonths(6)->translatedFormat('d F Y'),
            ],
            'wali_nagari' => 'HENDRO PUTRA MARDANI, S.Or',
        ];
    }

    // ─────────────────────────────────────────────────────────────
    // CRUD
    // ─────────────────────────────────────────────────────────────

    public function index()
    {
        $surat = Surat::with('pengguna')->latest()->paginate(10);
        return view('admin.surat.index', compact('surat'));
    }

    public function create(Request $request)
    {
        $jenisSurat     = $this->daftarJenisSurat();
        $wargaTerpilih  = null;

        if ($request->filled('warga_id')) {
            $wargaTerpilih = Warga::find($request->warga_id);
        }

        return view('admin.surat.create', compact('jenisSurat', 'wargaTerpilih'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pemohon'      => 'required|string|max:255',
            'nik'               => 'nullable|string|max:20',
            'tempat_lahir'      => 'nullable|string|max:255',
            'tanggal_lahir'     => 'nullable|date',
            'jenis_kelamin'     => 'nullable|in:Laki-Laki,Perempuan',
            'status_perkawinan' => 'nullable|string|max:50',
            'kewarganegaraan'   => 'nullable|string|max:10',
            'agama'             => 'nullable|string|max:50',
            'pekerjaan'         => 'nullable|string|max:255',
            'alamat'            => 'required|string',
            'jenis_surat'       => 'required|string',
            'keterangan_tambahan' => 'nullable|string',
        ]);

        $surat = new Surat();
        $surat->id_pengguna         = Auth::id();
        $surat->warga_id            = $request->warga_id ?: null;
        $surat->nama_pemohon        = $request->nama_pemohon;
        $surat->nik                 = $request->nik;
        $surat->tempat_lahir        = $request->tempat_lahir;
        $surat->tanggal_lahir       = $request->tanggal_lahir;
        $surat->jenis_kelamin       = $request->jenis_kelamin;
        $surat->status_perkawinan   = $request->status_perkawinan;
        $surat->kewarganegaraan     = $request->kewarganegaraan;
        $surat->agama               = $request->agama;
        $surat->pekerjaan           = $request->pekerjaan;
        $surat->alamat              = $request->alamat;
        $surat->jenis_surat         = $request->jenis_surat;
        $surat->keterangan_tambahan = $request->keterangan_tambahan;
        $surat->tanggal_berlaku     = now()->addMonths(6);
        $surat->save();

        // Generate nomor setelah id tersedia
        $surat->nomor_surat = $this->generateNomorSurat($surat);
        $surat->save();

        return redirect()->route('admin.surat.show', $surat->id)
            ->with('success', 'Surat berhasil dibuat!');
    }

    public function show(Surat $surat)
    {
        $templateView = $this->getTemplateView($surat->jenis_surat);

        if (!$templateView) {
            return redirect()->route('admin.surat.index')
                ->with('error', 'Template untuk jenis surat ini belum tersedia!');
        }

        $data = $this->prepareTemplateData($surat);
        return view('admin.surat.show', compact('surat', 'templateView', 'data'));
    }

    public function edit(Surat $surat)
    {
        $jenisSurat = $this->daftarJenisSurat();
        return view('admin.surat.edit', compact('surat', 'jenisSurat'));
    }

    public function update(Request $request, Surat $surat)
    {
        $request->validate([
            'nama_pemohon'      => 'required|string|max:255',
            'nik'               => 'nullable|string|max:20',
            'tempat_lahir'      => 'nullable|string|max:255',
            'tanggal_lahir'     => 'nullable|date',
            'jenis_kelamin'     => 'nullable|in:Laki-Laki,Perempuan',
            'status_perkawinan' => 'nullable|string|max:50',
            'kewarganegaraan'   => 'nullable|string|max:10',
            'agama'             => 'nullable|string|max:50',
            'pekerjaan'         => 'nullable|string|max:255',
            'alamat'            => 'required|string',
            'jenis_surat'       => 'required|string',
            'keterangan_tambahan' => 'nullable|string',
        ]);

        // Jika jenis surat berubah, regenerate nomor surat
        $perluRegenerasi = $surat->jenis_surat !== $request->jenis_surat;

        $surat->update([
            'nama_pemohon'        => $request->nama_pemohon,
            'nik'                 => $request->nik,
            'tempat_lahir'        => $request->tempat_lahir,
            'tanggal_lahir'       => $request->tanggal_lahir,
            'jenis_kelamin'       => $request->jenis_kelamin,
            'status_perkawinan'   => $request->status_perkawinan,
            'kewarganegaraan'     => $request->kewarganegaraan,
            'agama'               => $request->agama,
            'pekerjaan'           => $request->pekerjaan,
            'alamat'              => $request->alamat,
            'jenis_surat'         => $request->jenis_surat,
            'keterangan_tambahan' => $request->keterangan_tambahan,
        ]);

        if ($perluRegenerasi) {
            $surat->nomor_surat = $this->generateNomorSurat($surat);
            $surat->save();
        }

        return redirect()->route('admin.surat.show', $surat->id)
            ->with('success', 'Surat berhasil diperbarui!');
    }

    public function destroy(Surat $surat)
    {
        $surat->delete();
        return redirect()->route('admin.surat.index')
            ->with('success', 'Surat berhasil dihapus!');
    }

    public function print(Surat $surat)
    {
        $templateView = $this->getTemplateView($surat->jenis_surat);

        if (!$templateView) {
            abort(404, 'Template surat tidak ditemukan.');
        }

        $data = $this->prepareTemplateData($surat);
        $data['autoPrint'] = true;

        return view($templateView, $data);
    }

    public function download(Surat $surat)
    {
        return redirect()->route('admin.surat.print', $surat->id);
    }
}
