@extends('admin.layouts.app')

@section('title', 'Kelola Pengguna')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Pengguna</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-user-plus"></i> Tambah Pengguna
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Search Form -->
                    <form method="GET" action="{{ route('admin.users.index') }}" class="mb-3">
                        <div class="row">
                            <div class="col-md-3">
                                <input type="text" name="search" class="form-control"
                                    placeholder="Cari nama atau email..." value="{{ request('search') }}">
                            </div>
                            <div class="col-md-3">
                                <select name="role" class="form-control">
                                    <option value="">Semua Peran</option>
                                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                                    <option value="wali" {{ request('role') == 'wali' ? 'selected' : '' }}>Wali Nagari
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-info">
                                    <i class="fas fa-search"></i> Cari
                                </button>
                            </div>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Peran</th>
                                    <th>Status</th>
                                    <th>Terakhir Login</th>
                                    <th width="20%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($users as $index => $user)
                                    <tr>
                                        <td>{{ $index + 1 + ($users->currentPage() - 1) * $users->perPage() }}</td>
                                        <td>
                                            <strong>{{ $user->nama }}</strong>
                                            @if (auth()->id() == $user->id)
                                                <span class="badge badge-success">Anda</span>
                                            @endif
                                        </td>
                                        <td>{{ $user->email }}</td>
                                        <td>
                                            @if ($user->role == 'admin')
                                                <span class="badge badge-danger">Admin</span>
                                            @else
                                                <span class="badge badge-info">Wali Nagari</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if (isset($user->is_active))
                                                @if ($user->is_active)
                                                    <span class="badge badge-success">Aktif</span>
                                                @else
                                                    <span class="badge badge-secondary">Nonaktif</span>
                                                @endif
                                            @else
                                                <span class="badge badge-success">Aktif</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if (isset($user->last_login_at))
                                                {{ $user->last_login_at->format('d/m/Y H:i') }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.users.show', $user->id) }}"
                                                    class="btn btn-sm btn-info" title="Detail">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.users.edit', $user->id) }}"
                                                    class="btn btn-sm btn-warning" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                @if (auth()->id() != $user->id)
                                                    <form action="{{ route('admin.users.reset-password', $user->id) }}"
                                                        method="POST" class="d-inline"
                                                        onsubmit="return confirm('Reset password pengguna ini?')">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-secondary"
                                                            title="Reset Password">
                                                            <i class="fas fa-key"></i>
                                                        </button>
                                                    </form>
                                                    @if (isset($user->is_active))
                                                        <form action="{{ route('admin.users.toggle-status', $user->id) }}"
                                                            method="POST" class="d-inline">
                                                            @csrf
                                                            <button type="submit"
                                                                class="btn btn-sm {{ $user->is_active ? 'btn-warning' : 'btn-success' }}"
                                                                title="{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                                                <i
                                                                    class="fas {{ $user->is_active ? 'fa-user-slash' : 'fa-user-check' }}"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                    @php
                                                        $suratCount = $user->surat()->count();
                                                    @endphp
                                                    @if ($suratCount == 0)
                                                        <form action="{{ route('admin.users.destroy', $user->id) }}"
                                                            method="POST" class="d-inline"
                                                            onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger"
                                                                title="Hapus">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    @else
                                                        <button class="btn btn-sm btn-danger" disabled
                                                            title="Tidak dapat dihapus karena memiliki {{ $suratCount }} surat">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    @endif
                                                @else
                                                    <button class="btn btn-sm btn-secondary" disabled title="Akun Anda">
                                                        <i class="fas fa-user"></i>
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">Belum ada pengguna</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center">
                        {{ $users->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Info Card -->
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Statistik Pengguna</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <div class="info-box">
                                <span class="info-box-icon bg-danger"><i class="fas fa-user-shield"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Admin</span>
                                    <span
                                        class="info-box-number">{{ \App\Models\User::where('role', 'admin')->count() }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="info-box">
                                <span class="info-box-icon bg-info"><i class="fas fa-user"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Wali Nagari</span>
                                    <span
                                        class="info-box-number">{{ \App\Models\User::where('role', 'wali')->count() }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Informasi</h3>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <h5><i class="icon fas fa-info"></i> Tentang Pengguna</h5>
                        <ul class="mb-0">
                            <li><strong>Admin:</strong> Akses penuh ke semua fitur</li>
                            <li><strong>Wali Nagari:</strong> Akses terbatas sesuai peran</li>
                            <li>Pengguna yang memiliki surat tidak bisa dihapus</li>
                            <li>Password default: <code>password123</code></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('css')
    <style>
        .btn-group .btn {
            margin-right: 2px;
        }

        .table th {
            background-color: #f4f6f9;
        }

        .info-box {
            display: flex;
            min-height: 80px;
            background: #fff;
            width: 100%;
            box-shadow: 0 0 1px rgba(0, 0, 0, .125), 0 1px 3px rgba(0, 0, 0, .2);
            border-radius: 0.25rem;
            margin-bottom: 10px;
        }

        .info-box-icon {
            border-radius: 0.25rem 0 0 0.25rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.875rem;
            font-weight: 700;
            text-align: center;
            text-shadow: 0 0 1px rgba(0, 0, 0, .2);
            width: 70px;
            color: #fff;
        }

        .info-box-content {
            display: flex;
            flex-direction: column;
            justify-content: center;
            line-height: 1.8;
            flex: 1;
            padding: 0 10px;
        }

        .info-box-text {
            display: block;
            font-size: 1rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .info-box-number {
            display: block;
            font-weight: 700;
            font-size: 1.25rem;
        }
    </style>
@endpush
