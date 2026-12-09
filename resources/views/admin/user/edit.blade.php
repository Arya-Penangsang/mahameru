@extends('layouts.admin')

@section('title', 'Ubah Pengelola #' . $user->name)
@section('page_title', 'Perbarui Data Pengelola')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-custom bg-white p-4">
            <div class="d-flex align-items-center justify-content-between border-bottom pb-3 mb-4">
                <div>
                    <h5 class="fw-bold mb-1">Ubah Akun: {{ $user->name }}</h5>
                    <small class="text-muted">Perbarui biodata, reset kata sandi, atau sesuaikan otoritas peran.</small>
                </div>
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                    &larr; Kembali
                </a>
            </div>

            <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Alamat Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Kata Sandi Baru (Opsional)</label>
                    <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah kata sandi">
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-semibold">Status Keaktifan Akun <span class="text-danger">*</span></label>
                    <select name="is_active" class="form-select" required>
                        <option value="1" {{ old('is_active', $user->is_active) ? 'selected' : '' }}>Aktif (Dapat masuk ke dashboard)</option>
                        <option value="0" {{ !old('is_active', $user->is_active) ? 'selected' : '' }}>Nonaktif (Diblokir)</option>
                    </select>
                </div>

                <!-- Role Checkboxes -->
                <div class="mb-4">
                    <label class="form-label small fw-bold text-dark d-block mb-2">
                        Peran & Otoritas Akses <span class="text-danger">*</span>
                    </label>
                    <div class="row g-2">
                        @foreach($roles as $role)
                            <div class="col-md-6">
                                <div class="card border p-3 h-100 rounded-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="roles[]" value="{{ $role->id }}" id="role{{ $role->id }}" {{ in_array($role->id, old('roles', $userRoleIds)) ? 'checked' : '' }}>
                                        <label class="form-check-label fw-semibold small" for="role{{ $role->id }}">
                                            {{ $role->label }}
                                        </label>
                                        <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">
                                            {{ $role->description }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-light px-4">Batal</a>
                    <button type="submit" class="btn btn-primary px-4 fw-semibold">
                        <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
