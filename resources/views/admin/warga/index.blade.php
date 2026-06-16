@extends('admin.layouts.app')

@section('title', 'Data Warga')

@section('breadcrumb')
    <li class="breadcrumb-item active">Data Warga</li>
@endsection

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
            <div class="card-body text-white py-4">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h3 class="mb-1 fw-bold"><i class="fas fa-users me-2"></i>Data Master Warga</h3>
                        <p class="mb-0 opacity-75">Kelola data warga Nagari Barung Barung Belantai Selatan</p>
                    </div>
                    <div class="col-md-4 text-end">
                        <a href="{{ route('admin.warga.create') }}" class="btn btn-white btn-lg">
                            <i class="fas fa-user-plus me-2"></i>Tambah Warga
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-semibold"><i class="fas fa-list me-2 text-success"></i>Daftar Warga</h5>
        <form method="GET" action="{{ route('admin.warga.index') }}" class="d-flex gap-2">
            <input type="text" name="search" class="form-control form-control-sm" style="width:250px"
                placeholder="Cari nama / NIK..." value="{{ request('search') }}">
            <button class="btn btn-sm btn-primary"><i class="fas fa-search"></i></button>
            @if(request('search'))
                <a href="{{ route('admin.warga.index') }}" class="btn btn-sm btn-secondary">Reset</a>
            @endif
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">No</th>
                        <th>Nama</th>
                        <th>NIK</th>
                        <th>Tgl Lahir</th>
                        <th>Jenis Kelamin</th>
                        <th>Pekerjaan</th>
                        <th>No. Telepon</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($warga as $index => $w)
                    <tr>
                        <td class="ps-4">{{ $warga->firstItem() + $index }}</td>
                        <td>
                            <div class="fw-semibold">{{ $w->nama }}</div>
                            <small class="text-muted">{{ Str::limit($w->alamat, 35) }}</small>
                        </td>
                        <td><span class="badge bg-light text-dark">{{ $w->nik ?? '-' }}</span></td>
                        <td>
                            @if($w->tanggal_lahir)
                                {{ $w->tanggal_lahir->format('d/m/Y') }}
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $w->jenis_kelamin === 'Laki-Laki' ? 'bg-primary' : 'bg-danger' }} bg-opacity-10 {{ $w->jenis_kelamin === 'Laki-Laki' ? 'text-primary' : 'text-danger' }}">
                                {{ $w->jenis_kelamin }}
                            </span>
                        </td>
                        <td>{{ $w->pekerjaan ?? '-' }}</td>
                        <td>{{ $w->no_telepon ?? '-' }}</td>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.warga.show', $w->id) }}" class="btn btn-sm btn-outline-info" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.warga.edit', $w->id) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.warga.destroy', $w->id) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Hapus data warga {{ $w->nama }}?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="fas fa-users fa-3x mb-3 opacity-25 d-block"></i>
                            @if(request('search'))
                                Tidak ada warga dengan kata kunci "<strong>{{ request('search') }}</strong>"
                            @else
                                Belum ada data warga.<br>
                                <a href="{{ route('admin.warga.create') }}" class="btn btn-success mt-3">
                                    <i class="fas fa-user-plus me-2"></i>Tambah Warga Pertama
                                </a>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($warga->hasPages())
    <div class="card-footer bg-white border-0 py-3">
        {{ $warga->links() }}
    </div>
    @endif
</div>
@endsection
