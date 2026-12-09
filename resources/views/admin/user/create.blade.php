@extends('layouts.admin')

@section('title', 'Tambah Pengelola Baru')
@section('page_title', 'Tambah Akun Pengelola')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-custom bg-white p-4">
            <div class="d-flex align-items-center justify-content-between border-bottom pb-3 mb-4">
                <div>
                    <h5 class="fw-bold mb-1">Form Pengguna Baru</h5>
                    <small class="text-muted">Buat kredensial akun dan tentukan kewenangan akses modul.</small>
                </div>
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                    &larr; Kembali
                </a>
            </div>

            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" placeholder="Contoh: Ahmad Fauzi" value="{{ old('name') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Alamat Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" placeholder="nama@wonosobokab.go.id" value="{{ old('email') }}" required>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-semibold">Kata Sandi Awal <span class="text-danger">*</span></label>
                    <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter" required>
                </div>

                <!-- Role Checkboxes -->
                <div class="mb-4">
                    <label class="form-label small fw-bold text-dark d-block mb-2">
                        Pilih Peran & Otoritas Akses (Role-Based Access Control) <span class="text-danger">*</span>
                    </label>
                    <div class="row g-2">
                        @foreach($roles as $role)
                            <div class="col-md-6">
                                <div class="card border p-3 h-100 rounded-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="roles[]" value="{{ $role->id }}" id="role{{ $role->id }}" {{ is_array(old('roles')) && in_array($role->id, old('roles')) ? 'checked' : '' }}>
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
                        <i class="bi bi-save me-1"></i> Simpan Pengelola
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
