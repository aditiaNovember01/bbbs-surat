@extends('admin.layouts.app')

@section('title', 'Edit Pengguna')

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Form Edit Pengguna</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="nama">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="nama" id="nama"
                                class="form-control @error('nama') is-invalid @enderror"
                                value="{{ old('nama', $user->nama) }}" placeholder="Masukkan nama lengkap" required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" id="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', $user->email) }}" placeholder="Masukkan email" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="role">Peran <span class="text-danger">*</span></label>
                            <select name="role" id="role" class="form-control @error('role') is-invalid @enderror"
                                required>
                                <option value="">Pilih Peran</option>
                                <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin
                                </option>
                                <option value="wali" {{ old('role', $user->role) == 'wali' ? 'selected' : '' }}>Wali
                                    Nagari</option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="password">Password Baru (Opsional)</label>
                            <div class="input-group">
                                <input type="password" name="password" id="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Kosongkan jika tidak ingin mengubah password">
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-outline-secondary" id="generate-password">
                                        <i class="fas fa-magic"></i> Generate
                                    </button>
                                </div>
                            </div>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Minimal 6 karakter. Kosongkan jika tidak ingin mengubah
                                password.</small>
                        </div>

                        <div class="form-group">
                            <label for="password_confirmation">Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                class="form-control" placeholder="Konfirmasi password baru">
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Pengguna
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
                    <h3 class="card-title">Informasi Pengguna</h3>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>ID</strong></td>
                            <td>: {{ $user->id }}</td>
                        </tr>
                        <tr>
                            <td><strong>Dibuat</strong></td>
                            <td>: {{ $user->created_at->format('d F Y H:i') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Terakhir Update</strong></td>
                            <td>: {{ $user->updated_at->format('d F Y H:i') }}</td>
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
                    </table>

                    <hr>

                    <div class="alert alert-info">
                        <h5><i class="icon fas fa-info"></i> Petunjuk</h5>
                        <ul class="mb-0">
                            <li>Email harus unik</li>
                            <li>Password minimal 6 karakter</li>
                            <li>Kosongkan password jika tidak ingin mengubah</li>
                            <li>Peran dapat diubah sesuai kebutuhan</li>
                        </ul>
                    </div>

                    @if (auth()->id() == $user->id)
                        <div class="alert alert-warning">
                            <h5><i class="icon fas fa-exclamation-triangle"></i> Perhatian</h5>
                            <p class="mb-0">Anda sedang mengedit akun Anda sendiri. Perubahan akan langsung berlaku.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function() {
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

                // Validasi password jika diisi
                if (password.length > 0) {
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
                }

                return true;
            });
        });
    </script>
@endpush
