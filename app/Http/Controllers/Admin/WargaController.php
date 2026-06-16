<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Warga;
use Illuminate\Http\Request;

class WargaController extends Controller
{
    public function index(Request $request)
    {
        $query = Warga::latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%")
                  ->orWhere('alamat', 'like', "%{$search}%");
            });
        }

        $warga = $query->paginate(15)->withQueryString();
        return view('admin.warga.index', compact('warga'));
    }

    public function create()
    {
        return view('admin.warga.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'             => 'required|string|max:100',
            'nik'              => 'nullable|string|size:16|unique:warga,nik',
            'tempat_lahir'     => 'nullable|string|max:100',
            'tanggal_lahir'    => 'nullable|date',
            'jenis_kelamin'    => 'required|in:Laki-Laki,Perempuan',
            'status_perkawinan'=> 'required|string|max:50',
            'kewarganegaraan'  => 'required|string|max:10',
            'agama'            => 'required|string|max:50',
            'pekerjaan'        => 'nullable|string|max:100',
            'alamat'           => 'required|string',
            'no_kk'            => 'nullable|string|max:16',
            'no_telepon'       => 'nullable|string|max:15',
        ]);

        Warga::create($request->all());

        return redirect()->route('admin.warga.index')
            ->with('success', 'Data warga berhasil ditambahkan!');
    }

    public function show(Warga $warga)
    {
        $riwayatSurat = $warga->surat()->latest()->paginate(10);
        return view('admin.warga.show', compact('warga', 'riwayatSurat'));
    }

    public function edit(Warga $warga)
    {
        return view('admin.warga.edit', compact('warga'));
    }

    public function update(Request $request, Warga $warga)
    {
        $request->validate([
            'nama'             => 'required|string|max:100',
            'nik'              => 'nullable|string|size:16|unique:warga,nik,' . $warga->id,
            'tempat_lahir'     => 'nullable|string|max:100',
            'tanggal_lahir'    => 'nullable|date',
            'jenis_kelamin'    => 'required|in:Laki-Laki,Perempuan',
            'status_perkawinan'=> 'required|string|max:50',
            'kewarganegaraan'  => 'required|string|max:10',
            'agama'            => 'required|string|max:50',
            'pekerjaan'        => 'nullable|string|max:100',
            'alamat'           => 'required|string',
            'no_kk'            => 'nullable|string|max:16',
            'no_telepon'       => 'nullable|string|max:15',
        ]);

        $warga->update($request->all());

        return redirect()->route('admin.warga.index')
            ->with('success', 'Data warga berhasil diperbarui!');
    }

    public function destroy(Warga $warga)
    {
        $warga->delete();
        return redirect()->route('admin.warga.index')
            ->with('success', 'Data warga berhasil dihapus!');
    }

    /**
     * API endpoint untuk live search (AJAX) di form surat.
     */
    public function search(Request $request)
    {
        $q = $request->get('q', '');
        $warga = Warga::where('nama', 'like', "%{$q}%")
            ->orWhere('nik', 'like', "%{$q}%")
            ->orderBy('nama')
            ->limit(10)
            ->get(['id', 'nama', 'nik', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin',
                   'status_perkawinan', 'kewarganegaraan', 'agama', 'pekerjaan', 'alamat']);

        return response()->json($warga);
    }
}
