@extends('admin.layouts.app')

@section('title', 'Tambah Pengguna')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Form Tambah Pengguna</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.users.store') }}" method="POST">
                    @csrf
                    
                    <div class="form-group">
                        <label for="nama">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="nama" id="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama') }}" placeholder="Masukkan nama lengkap" required>
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="Masukkan email" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                                        <label for="role">Peran <span class="text-danger">*</span></label>
                <select name="role" id="role" class="form-control @error('role') is-invalid @enderror" required>
                    <option value="">Pilih Peran</option>
                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="wali" {{ old('role') == 'wali' ? 'selected' : '' }}>Wali Nagari</option>
                </select>
                @error('role')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="Masukkan password" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">Minimal 6 karakter</small>
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Konfirmasi Password <span class="text-danger">*</span></label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Konfirmasi password" required>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Pengguna
                        </button>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Informasi Peran</h3>
            </div>
            <div class="card-body">
                <div class="alert alert-danger">
                    <h5><i class="icon fas fa-user-shield"></i> Admin</h5>
                    <ul class="mb-0">
                        <li>Akses penuh ke semua fitur</li>
                        <li>Kelola surat dan template</li>
                        <li>Kelola pengguna</li>
                        <li>Akses laporan</li>
                    </ul>
                </div>

                <div class="alert alert-info">
                    <h5><i class="icon fas fa-user"></i> Wali Nagari</h5>
                    <ul class="mb-0">
                        <li>Akses terbatas sesuai peran</li>
                        <li>Buat dan kelola surat</li>
                        <li>Lihat template surat</li>
                        <li>Akses laporan terbatas</li>
                    </ul>
                </div>

                <div class="alert alert-warning">
                    <h5><i class="icon fas fa-exclamation-triangle"></i> Perhatian</h5>
                    <ul class="mb-0">
                        <li>Email harus unik</li>
                        <li>Password minimal 6 karakter</li>
                        <li>Peran tidak bisa diubah setelah dibuat</li>
                        <li>Pengguna akan aktif secara default</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
$(document).ready(function() {
    // Validasi form
    $('form').on('submit', function() {
        var nama = $('#nama').val();
        var email = $('#email').val();
                        var peran = $('#role').val();
        var password = $('#password').val();
        var passwordConfirmation = $('#password_confirmation').val();

        if (!nama.trim()) {
            alert('Nama harus diisi!');
            $('#nama').focus();
            return false;
        }

        if (!email.trim()) {
            alert('Email harus diisi!');
            $('#email').focus();
            return false;
        }

        // Validasi format email
        var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            alert('Format email tidak valid!');
            $('#email').focus();
            return false;
        }

                    if (!peran) {
                alert('Pilih peran terlebih dahulu!');
                $('#role').focus();
            return false;
        }

        if (password.length < 6) {
            alert('Password minimal 6 karakter!');
            $('#password').focus();
            return false;
        }

        if (password !== passwordConfirmation) {
            alert('Konfirmasi password tidak cocok!');
            $('#password_confirmation').focus();
            return false;
        }

        return true;
    });

    // Auto-generate password
    $('#generate-password').click(function() {
        var chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        var password = '';
        for (var i = 0; i < 8; i++) {
            password += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        $('#password').val(password);
        $('#password_confirmation').val(password);
    });
});
</script>
@endpush 