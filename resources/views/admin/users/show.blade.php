@extends('admin.layouts.app')

@section('title', 'Detail Pengguna')

@section('content')
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Informasi Pengguna</h3>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>ID</strong></td>
                            <td>: {{ $user->id }}</td>
                        </tr>
                        <tr>
                            <td><strong>Nama</strong></td>
                            <td>: {{ $user->nama }}</td>
                        </tr>
                        <tr>
                            <td><strong>Email</strong></td>
                            <td>: {{ $user->email }}</td>
                        </tr>
                        <tr>
                            <td><strong>Peran</strong></td>
                            <td>:
                                @if ($user->role == 'admin')
                                    <span class="badge badge-danger">Admin</span>
                                @else
                                    <span class="badge badge-info">Wali Nagari</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Status</strong></td>
                            <td>:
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
                        </tr>
                        <tr>
                            <td><strong>Dibuat</strong></td>
                            <td>: {{ $user->created_at->format('d F Y H:i') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Terakhir Update</strong></td>
                            <td>: {{ $user->updated_at->format('d F Y H:i') }}</td>
                        </tr>
                        @if (isset($user->last_login_at))
                            <tr>
                                <td><strong>Terakhir Login</strong></td>
                                <td>: {{ $user->last_login_at->format('d F Y H:i') }}</td>
                            </tr>
                        @endif
                    </table>

                    <hr>

                    <div class="btn-group-vertical w-100" role="group">
                        <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-warning mb-2">
                            <i class="fas fa-edit"></i> Edit Pengguna
                        </a>
                        @if (auth()->id() != $user->id)
                            <form action="{{ route('admin.users.reset-password', $user->id) }}" method="POST"
                                class="mb-2" onsubmit="return confirm('Reset password pengguna ini?')">
                                @csrf
                                <button type="submit" class="btn btn-secondary w-100">
                                    <i class="fas fa-key"></i> Reset Password
                                </button>
                            </form>
                            @if (isset($user->is_active))
                                <form action="{{ route('admin.users.toggle-status', $user->id) }}" method="POST"
                                    class="mb-2">
                                    @csrf
                                    <button type="submit"
                                        class="btn {{ $user->is_active ? 'btn-warning' : 'btn-success' }} w-100">
                                        <i class="fas {{ $user->is_active ? 'fa-user-slash' : 'fa-user-check' }}"></i>
                                        {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            @endif
                            @php
                                $suratCount = $user->surat()->count();
                            @endphp
                            @if ($suratCount == 0)
                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger w-100">
                                        <i class="fas fa-trash"></i> Hapus Pengguna
                                    </button>
                                </form>
                            @else
                                <button class="btn btn-danger w-100" disabled
                                    title="Tidak dapat dihapus karena memiliki {{ $suratCount }} surat">
                                    <i class="fas fa-trash"></i> Hapus Pengguna
                                </button>
                            @endif
                        @else
                            <button class="btn btn-secondary w-100" disabled>
                                <i class="fas fa-user"></i> Akun Anda
                            </button>
                        @endif
                        <a href="{{ route('admin.users.index') }}" class="btn btn-info">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Statistik Pengguna</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <div class="info-box">
                                <span class="info-box-icon bg-info"><i class="fas fa-envelope"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Total Surat</span>
                                    <span class="info-box-number">{{ $user->surat()->count() }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="info-box">
                                <span class="info-box-icon bg-success"><i class="fas fa-calendar-day"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Surat Hari Ini</span>
                                    <span
                                        class="info-box-number">{{ $user->surat()->whereDate('created_at', today())->count() }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <div class="info-box">
                                <span class="info-box-icon bg-warning"><i class="fas fa-calendar-week"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Surat Minggu Ini</span>
                                    <span
                                        class="info-box-number">{{ $user->surat()->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count() }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="info-box">
                                <span class="info-box-icon bg-primary"><i class="fas fa-calendar-alt"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Surat Bulan Ini</span>
                                    <span
                                        class="info-box-number">{{ $user->surat()->whereMonth('created_at', now()->month)->count() }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Surat Terbaru -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Surat Terbaru</h3>
                </div>
                <div class="card-body">
                    @php
                        $suratTerbaru = $user->surat()->latest()->take(5)->get();
                    @endphp

                    @if ($suratTerbaru->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Jenis Surat</th>
                                        <th>Pemohon</th>
                                        <th>Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($suratTerbaru as $surat)
                                        <tr>
                                            <td>{{ $surat->jenis_surat }}</td>
                                            <td>{{ $surat->nama_pemohon }}</td>
                                            <td>{{ $surat->created_at->format('d/m/Y') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted text-center">Belum ada surat</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('css')
    <style>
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
            font-size: 0.875rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .info-box-number {
            display: block;
            font-weight: 700;
            font-size: 1.25rem;
        }

        .btn-group-vertical .btn {
            text-align: left;
        }
    </style>
@endpush
