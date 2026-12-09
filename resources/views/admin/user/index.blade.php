@extends('layouts.admin')

@section('title', 'Manajemen Pengelola')
@section('page_title', 'Daftar Pengelola & Otoritas Sistem')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h5 class="fw-bold mb-1">Pengguna & Peran Akses (RBAC)</h5>
        <small class="text-muted">Kelola akun staf, hak akses per modul, dan status keaktifan pengguna secara individu maupun massal.</small>
    </div>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm fw-semibold">
        <i class="bi bi-person-plus-fill me-1"></i> Tambah Pengelola Baru
    </a>
</div>

<!-- Bulk Action Floating Bar (Muncul saat ada user yang dicentang) -->
<div id="bulkActionBar" class="card card-custom bg-dark text-white p-3 mb-3 d-none shadow border-primary border-2 animate__animated animate__fadeIn">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-primary fs-6 fw-bold px-3 py-2 rounded-pill" id="selectedCountBadge">
                0 Dipilih
            </span>
            <small class="text-light opacity-75">Terapkan tindakan sekaligus pada akun yang dicentang:</small>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <!-- Tombol Atur Peran Massal -->
            <button type="button" class="btn btn-light btn-sm fw-semibold rounded-pill px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#bulkRoleModal">
                <i class="bi bi-shield-lock-fill text-primary me-1"></i> Atur Hak Akses
            </button>

            <!-- Tombol Aktifkan Massal -->
            <button type="button" class="btn btn-success btn-sm fw-semibold rounded-pill px-3 shadow-sm" onclick="confirmBulkAction('activate', 'Aktifkan semua akun pengelola yang dipilih?')">
                <i class="bi bi-check-circle-fill me-1"></i> Aktifkan
            </button>

            <!-- Tombol Nonaktifkan Massal -->
            <button type="button" class="btn btn-warning btn-sm fw-semibold rounded-pill px-3 shadow-sm text-dark" onclick="confirmBulkAction('deactivate', 'Nonaktifkan semua akun pengelola yang dipilih?')">
                <i class="bi bi-pause-circle-fill me-1"></i> Nonaktifkan
            </button>

            <!-- Tombol Hapus Massal -->
            <button type="button" class="btn btn-danger btn-sm fw-semibold rounded-pill px-3 shadow-sm" onclick="confirmBulkAction('delete', 'YAKIN HAPUS akun pengelola yang dicentang? Tindakan ini tidak dapat dibatalkan!')">
                <i class="bi bi-trash-fill me-1"></i> Hapus Terpilih
            </button>

            <!-- Batal Centang -->
            <button type="button" class="btn btn-outline-light btn-sm rounded-pill px-3" onclick="clearSelection()">
                <i class="bi bi-x-circle me-1"></i> Batal
            </button>
        </div>
    </div>
</div>

<div class="card card-custom bg-white overflow-hidden shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th style="width: 44px;" class="text-center">
                        <div class="form-check m-0 d-flex justify-content-center">
                            <input class="form-check-input" type="checkbox" id="checkAllUser" title="Pilih Semua di Halaman Ini" style="cursor: pointer;">
                        </div>
                    </th>
                    <th>Nama Pengguna</th>
                    <th>Email</th>
                    <th>Peran / Hak Akses</th>
                    <th>Status</th>
                    <th>Login Terakhir</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                    <tr id="row-user-{{ $u->id }}">
                        <td class="text-center">
                            <div class="form-check m-0 d-flex justify-content-center">
                                <input class="form-check-input user-check" 
                                       type="checkbox" 
                                       value="{{ $u->id }}" 
                                       data-name="{{ $u->name }}"
                                       {{ $u->id === auth()->id() ? 'data-is-self="1"' : '' }}
                                       style="cursor: pointer;">
                            </div>
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ $u->name }}</div>
                            @if($u->id === auth()->id())
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle" style="font-size: 0.65rem;">
                                    <i class="bi bi-person-check-fill me-0.5"></i> Akun Anda
                                </span>
                            @endif
                        </td>
                        <td>{{ $u->email }}</td>
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                @forelse($u->roles as $r)
                                    <span class="badge bg-secondary-subtle text-dark border">{{ $r->label }}</span>
                                @empty
                                    <span class="text-muted small">Tanpa Peran</span>
                                @endforelse
                            </div>
                        </td>
                        <td>
                            <span class="badge {{ $u->is_active ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle' }}">
                                <i class="bi {{ $u->is_active ? 'bi-check-circle-fill' : 'bi-x-circle-fill' }} me-1"></i>
                                {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td><small class="text-muted">{{ $u->last_login_at ? $u->last_login_at->diffForHumans() : 'Belum pernah' }}</small></td>
                        <td class="text-end">
                            <a href="{{ route('admin.users.edit', $u->id) }}" class="btn btn-sm btn-outline-primary" title="Ubah">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @if($u->id !== auth()->id())
                                <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Hapus akun pengelola ini?');" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
        <div class="card-footer bg-white border-top py-3 d-flex justify-content-center">
            {{ $users->links() }}
        </div>
    @endif
</div>

<!-- Modal Atur Hak Akses / Peran Massal -->
<div class="modal fade" id="bulkRoleModal" tabindex="-1" aria-labelledby="bulkRoleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h6 class="modal-title fw-bold" id="bulkRoleModalLabel">
                    <i class="bi bi-shield-lock-fill me-1"></i> Atur Hak Akses Massal
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="alert alert-info py-2 px-3 small mb-3">
                    <i class="bi bi-info-circle-fill me-1"></i>
                    Akan diterapkan pada <strong id="modalTargetUserCount">0</strong> pengelola yang sedang dicentang.
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small text-dark mb-2">Pilih Peran / Hak Akses:</label>
                    <div class="d-flex flex-column gap-2 p-3 bg-light rounded border">
                        @foreach($roles as $role)
                            <div class="form-check">
                                <input class="form-check-input bulk-role-check" type="checkbox" value="{{ $role->id }}" id="role_{{ $role->id }}">
                                <label class="form-check-label small fw-semibold text-dark" for="role_{{ $role->id }}" style="cursor: pointer;">
                                    {{ $role->label }}
                                    <small class="text-muted fw-normal d-block" style="font-size: 0.72rem;">{{ $role->description ?? 'Hak akses modul ' . $role->name }}</small>
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small text-dark mb-1">Metode Penerapan:</label>
                    <div class="form-check mb-1">
                        <input class="form-check-input" type="radio" name="bulk_role_mode" id="modeAdd" value="add" checked>
                        <label class="form-check-label small" for="modeAdd" style="cursor: pointer;">
                            <strong>Tambahkan Peran</strong> <span class="text-muted">(Peran yang sudah ada tetap dipertahankan)</span>
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="bulk_role_mode" id="modeReplace" value="replace">
                        <label class="form-check-label small" for="modeReplace" style="cursor: pointer;">
                            <strong>Gantikan Semua Peran</strong> <span class="text-danger">(Semua peran lama ditimpa dengan pilihan di atas)</span>
                        </label>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light py-2">
                <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary btn-sm rounded-pill px-4 fw-semibold" onclick="submitBulkRoles()">
                    <i class="bi bi-check-lg me-1"></i> Terapkan Hak Akses
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Form Tersembunyi untuk Eksekusi Bulk Action -->
<form id="bulkForm" action="{{ route('admin.users.bulk') }}" method="POST" style="display: none;">
    @csrf
    <input type="hidden" name="action" id="bulkFormAction">
    <input type="hidden" name="role_mode" id="bulkFormRoleMode">
    <div id="bulkFormInputs"></div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const checkAll = document.getElementById('checkAllUser');
    const userChecks = document.querySelectorAll('.user-check');
    const bulkBar = document.getElementById('bulkActionBar');
    const countBadge = document.getElementById('selectedCountBadge');
    const modalTargetCount = document.getElementById('modalTargetUserCount');

    function updateBulkState() {
        const checkedBoxes = document.querySelectorAll('.user-check:checked');
        const count = checkedBoxes.length;

        if (count > 0) {
            bulkBar.classList.remove('d-none');
            countBadge.textContent = count + ' Pengguna Dipilih';
            modalTargetCount.textContent = count;
        } else {
            bulkBar.classList.add('d-none');
            countBadge.textContent = '0 Dipilih';
            modalTargetCount.textContent = '0';
        }

        // Highlight table row
        userChecks.forEach(cb => {
            const tr = cb.closest('tr');
            if (cb.checked) {
                tr.classList.add('table-primary');
            } else {
                tr.classList.remove('table-primary');
            }
        });

        // Check if all are checked
        if (checkAll) {
            checkAll.checked = (count > 0 && count === userChecks.length);
        }
    }

    if (checkAll) {
        checkAll.addEventListener('change', function () {
            userChecks.forEach(cb => {
                cb.checked = checkAll.checked;
            });
            updateBulkState();
        });
    }

    userChecks.forEach(cb => {
        cb.addEventListener('change', updateBulkState);
    });

    window.clearSelection = function () {
        userChecks.forEach(cb => cb.checked = false);
        if (checkAll) checkAll.checked = false;
        updateBulkState();
    };

    window.confirmBulkAction = function (action, confirmMsg) {
        const checkedBoxes = document.querySelectorAll('.user-check:checked');
        if (checkedBoxes.length === 0) {
            alert('Pilih minimal satu akun pengelola!');
            return;
        }

        if (confirm(confirmMsg)) {
            const form = document.getElementById('bulkForm');
            const formAction = document.getElementById('bulkFormAction');
            const formInputs = document.getElementById('bulkFormInputs');

            formAction.value = action;
            formInputs.innerHTML = '';

            checkedBoxes.forEach(cb => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'user_ids[]';
                input.value = cb.value;
                formInputs.appendChild(input);
            });

            form.submit();
        }
    };

    window.submitBulkRoles = function () {
        const checkedBoxes = document.querySelectorAll('.user-check:checked');
        const checkedRoles = document.querySelectorAll('.bulk-role-check:checked');

        if (checkedBoxes.length === 0) {
            alert('Pilih minimal satu akun pengelola!');
            return;
        }

        if (checkedRoles.length === 0) {
            alert('Pilih minimal satu peran/hak akses yang ingin diberikan!');
            return;
        }

        const roleMode = document.querySelector('input[name="bulk_role_mode"]:checked').value;
        const form = document.getElementById('bulkForm');
        const formAction = document.getElementById('bulkFormAction');
        const formRoleMode = document.getElementById('bulkFormRoleMode');
        const formInputs = document.getElementById('bulkFormInputs');

        formAction.value = 'assign_roles';
        formRoleMode.value = roleMode;
        formInputs.innerHTML = '';

        // Inject user IDs
        checkedBoxes.forEach(cb => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'user_ids[]';
            input.value = cb.value;
            formInputs.appendChild(input);
        });

        // Inject Role IDs
        checkedRoles.forEach(rb => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'roles[]';
            input.value = rb.value;
            formInputs.appendChild(input);
        });

        // Close modal and submit
        const modalEl = document.getElementById('bulkRoleModal');
        const modal = bootstrap.Modal.getInstance(modalEl);
        if (modal) modal.hide();

        form.submit();
    };
});
</script>
@endsection
