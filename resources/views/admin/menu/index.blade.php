@extends('layouts.admin')

@section('title', 'Struktur Menu Depan')
@section('page_title', 'Struktur Menu Depan')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1 d-flex align-items-center gap-2">
            Struktur Menu Depan
            <a href="{{ route('home') }}" target="_blank" class="text-muted small fs-6" title="Buka Website">
                <i class="bi bi-box-arrow-up-right"></i>
            </a>
        </h4>
        <p class="text-muted small mb-0">
            Atur menu navigasi dengan mudah. Seret (drag & drop) untuk mengurutkan atau memindahkan menu ke dalam kelompok lain.
        </p>
    </div>
    <button type="button" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-semibold shadow-sm d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#addMenuModal">
        <i class="bi bi-plus-lg"></i> Tambah Menu Baru
    </button>
</div>

<!-- Alert Tips Mengatur Menu -->
<div class="alert alert-light border shadow-sm p-3 mb-4 rounded-3">
    <div class="d-flex align-items-center gap-2 mb-2 text-primary fw-bold small">
        <i class="bi bi-info-circle-fill"></i> Tips Mengatur Menu:
    </div>
    <ul class="mb-0 ps-3 small text-muted lh-base">
        <li>Gunakan tombol pegangan <span class="badge bg-secondary-subtle text-secondary">☰</span> di sebelah kiri untuk menyeret menu.</li>
        <li>Seret menu sedikit ke kanan dan letakkan di bawah menu lain untuk menjadikannya sub-menu (anak menu).</li>
        <li>Setiap tombol saklar (<span class="badge bg-success-subtle text-success">Switch</span>) langsung menyimpan status aktif/nonaktif ke database secara instan!</li>
    </ul>
</div>

<!-- Control Bar: Search & Expand/Collapse -->
<div class="card card-custom p-3 mb-3">
    <div class="row g-2 align-items-center justify-content-between">
        <div class="col-md-4">
            <span class="fw-bold small text-dark d-flex align-items-center gap-2">
                <i class="bi bi-list-nested text-primary"></i> Struktur Navigasi Menu
            </span>
        </div>
        <div class="col-md-5">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-light text-muted border-end-0">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" id="searchMenuInput" class="form-control border-start-0" placeholder="Cari nama, URL, atau kategori menu...">
            </div>
        </div>
        <div class="col-md-3 text-md-end">
            <div class="btn-group btn-group-sm" role="group">
                <button type="button" class="btn btn-outline-secondary" id="btnExpandAll">
                    <i class="bi bi-chevron-down me-1"></i> Buka Semua
                </button>
                <button type="button" class="btn btn-outline-secondary" id="btnCollapseAll">
                    <i class="bi bi-chevron-right me-1"></i> Tutup Semua
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Daftar Pohon Menu (Nested Tree) -->
<div class="card card-custom p-3">
    <div id="menuTreeContainer" class="d-flex flex-column gap-2">
        @forelse($rootMenus as $menu)
            <!-- Root Menu Item -->
            <div class="menu-item border rounded-3 p-3 bg-white" data-id="{{ $menu->id }}">
                <div class="d-flex align-items-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-3 flex-grow-1">
                        <!-- Handle Drag -->
                        <span class="drag-handle text-muted" style="cursor: grab;" title="Geser untuk mengurutkan">
                            <i class="bi bi-list fs-5"></i>
                        </span>

                        <!-- Toggle Dropdown Anak (jika ada anak) -->
                        @if($menu->children->isNotEmpty())
                            <button type="button" class="btn btn-sm btn-link p-0 text-decoration-none text-muted toggle-children-btn" data-target="#children-{{ $menu->id }}">
                                <i class="bi bi-chevron-down fs-6"></i>
                            </button>
                        @else
                            <span style="width: 14px;"></span>
                        @endif

                        <!-- Nama Menu -->
                        <span class="fw-bold text-dark menu-name-text">{{ $menu->name }}</span>

                        <!-- Badge Kategori Opsional -->
                        @if($menu->badge_category)
                            <span class="badge bg-info-subtle text-info border border-info-subtle small py-1 px-2">
                                {{ $menu->badge_category }}
                            </span>
                        @endif

                        <!-- Badge Tipe & URL -->
                        <span class="badge bg-secondary-subtle text-secondary small py-1 px-2">
                            {{ ucfirst($menu->type) }}
                        </span>
                        <small class="text-muted font-monospace menu-url-text">{{ $menu->url }}</small>
                    </div>

                    <!-- Action Controls: Switch, Edit, Delete -->
                    <div class="d-flex align-items-center gap-2">
                        <!-- Toggle Switch Aktif/Nonaktif -->
                        <div class="form-check form-switch mb-0" title="Aktif / Nonaktifkan di Navbar">
                            <input class="form-check-input menu-toggle-switch" type="checkbox" role="switch" data-id="{{ $menu->id }}" {{ $menu->is_active ? 'checked' : '' }}>
                        </div>

                        <!-- Divider -->
                        <span class="text-muted opacity-50">|</span>

                        <!-- Tombol Edit -->
                        <button type="button" class="btn btn-sm btn-link text-warning p-1 btn-edit-menu" 
                                data-id="{{ $menu->id }}"
                                data-name="{{ $menu->name }}"
                                data-url="{{ $menu->url }}"
                                data-parent="{{ $menu->parent_id }}"
                                data-target="{{ $menu->target }}"
                                data-type="{{ $menu->type }}"
                                data-badge="{{ $menu->badge_category }}"
                                data-icon="{{ $menu->icon }}"
                                data-active="{{ $menu->is_active ? '1' : '0' }}"
                                title="Edit Menu">
                            <i class="bi bi-pencil-square fs-6"></i>
                        </button>

                        <!-- Tombol Hapus -->
                        <form action="{{ route('admin.menus.destroy', $menu->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus menu ini beserta anak menunya?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-link text-danger p-1" title="Hapus Menu">
                                <i class="bi bi-trash fs-6"></i>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Children Container (Sub-Menu Level 2) -->
                @if($menu->children->isNotEmpty())
                    <div class="children-container mt-3 ps-4 ms-2 border-start d-flex flex-column gap-2" id="children-{{ $menu->id }}">
                        @foreach($menu->children as $child)
                            <div class="menu-child-item border rounded-3 p-2 bg-light bg-opacity-50" data-id="{{ $child->id }}">
                                <div class="d-flex align-items-center justify-content-between gap-3">
                                    <div class="d-flex align-items-center gap-2 flex-grow-1">
                                        <span class="drag-handle text-muted" style="cursor: grab;">
                                            <i class="bi bi-list fs-6"></i>
                                        </span>
                                        <span class="text-muted">&gt;</span>
                                        <span class="fw-semibold text-dark menu-name-text">{{ $child->name }}</span>

                                        @if($child->badge_category)
                                            <span class="badge bg-info-subtle text-info border border-info-subtle small py-1 px-2" style="font-size: 0.7rem;">
                                                {{ $child->badge_category }}
                                            </span>
                                        @endif

                                        <span class="badge bg-secondary-subtle text-secondary small py-1 px-2" style="font-size: 0.7rem;">
                                            {{ ucfirst($child->type) }}
                                        </span>
                                        <small class="text-muted font-monospace menu-url-text" style="font-size: 0.75rem;">{{ $child->url }}</small>
                                    </div>

                                    <div class="d-flex align-items-center gap-2">
                                        <div class="form-check form-switch mb-0">
                                            <input class="form-check-input menu-toggle-switch" type="checkbox" role="switch" data-id="{{ $child->id }}" {{ $child->is_active ? 'checked' : '' }}>
                                        </div>
                                        <span class="text-muted opacity-50">|</span>
                                        <button type="button" class="btn btn-sm btn-link text-warning p-1 btn-edit-menu" 
                                                data-id="{{ $child->id }}"
                                                data-name="{{ $child->name }}"
                                                data-url="{{ $child->url }}"
                                                data-parent="{{ $child->parent_id }}"
                                                data-target="{{ $child->target }}"
                                                data-type="{{ $child->type }}"
                                                data-badge="{{ $child->badge_category }}"
                                                data-icon="{{ $child->icon }}"
                                                data-active="{{ $child->is_active ? '1' : '0' }}"
                                                title="Edit Sub-menu">
                                            <i class="bi bi-pencil-square fs-6"></i>
                                        </button>
                                        <form action="{{ route('admin.menus.destroy', $child->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus sub-menu ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-link text-danger p-1" title="Hapus">
                                                <i class="bi bi-trash fs-6"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @empty
            <div class="text-center py-5 text-muted">
                <i class="bi bi-menu-button-wide fs-1 d-block mb-2 text-secondary"></i>
                <p class="mb-0">Belum ada menu navigasi yang terdaftar.</p>
            </div>
        @endforelse
    </div>
</div>

<!-- Modal Tambah Menu Baru -->
<div class="modal fade" id="addMenuModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('admin.menus.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle text-primary me-2"></i> Tambah Menu Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Label Menu <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Berita, Profil, PPID" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Tautan URL / Path <span class="text-danger">*</span></label>
                        <input type="text" name="url" class="form-control" placeholder="Contoh: /arsip atau https://wonosobokab.go.id" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Induk Menu (Parent)</label>
                            <select name="parent_id" class="form-select">
                                <option value="">-- Menu Utama (Root) --</option>
                                @foreach($allParents as $p)
                                    <option value="{{ $p->id }}">{{ $p->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Tipe Tautan</label>
                            <select name="type" class="form-select">
                                <option value="internal">Internal Website</option>
                                <option value="external">Eksternal</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Target Tab</label>
                            <select name="target" class="form-select">
                                <option value="_self">Tab Saat Ini (_self)</option>
                                <option value="_blank">Tab Baru (_blank)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Badge Kategori <small class="text-muted">(Opsional)</small></label>
                            <input type="text" name="badge_category" class="form-control" placeholder="Contoh: Informasi Berkala">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Ikon Bootstrap <small class="text-muted">(Opsional)</small></label>
                        <input type="text" name="icon" class="form-control" placeholder="Contoh: bi-archive, bi-globe">
                    </div>

                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="addIsActive" checked>
                        <label class="form-check-label small" for="addIsActive">Langsung aktifkan di Navbar</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan Menu</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Menu -->
<div class="modal fade" id="editMenuModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form id="editMenuForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square text-warning me-2"></i> Edit Menu Navigasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Label Menu <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="edit_name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Tautan URL / Path <span class="text-danger">*</span></label>
                        <input type="text" name="url" id="edit_url" class="form-control" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Induk Menu (Parent)</label>
                            <select name="parent_id" id="edit_parent_id" class="form-select">
                                <option value="">-- Menu Utama (Root) --</option>
                                @foreach($allParents as $p)
                                    <option value="{{ $p->id }}">{{ $p->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Tipe Tautan</label>
                            <select name="type" id="edit_type" class="form-select">
                                <option value="internal">Internal Website</option>
                                <option value="external">Eksternal</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Target Tab</label>
                            <select name="target" id="edit_target" class="form-select">
                                <option value="_self">Tab Saat Ini (_self)</option>
                                <option value="_blank">Tab Baru (_blank)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Badge Kategori</label>
                            <input type="text" name="badge_category" id="edit_badge_category" class="form-control">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Ikon Bootstrap</label>
                        <input type="text" name="icon" id="edit_icon" class="form-control">
                    </div>

                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="edit_is_active">
                        <label class="form-check-label small" for="edit_is_active">Status Aktif di Navbar</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Perbarui Menu</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    // 1. Live Search Menu Filter
    const searchInput = document.getElementById('searchMenuInput');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase().trim();
            const items = document.querySelectorAll('.menu-item');

            items.forEach(item => {
                const text = item.textContent.toLowerCase();
                if (text.includes(query)) {
                    item.style.display = '';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    }

    // 2. Expand / Collapse All
    document.getElementById('btnExpandAll')?.addEventListener('click', () => {
        document.querySelectorAll('.children-container').forEach(c => c.classList.remove('d-none'));
        document.querySelectorAll('.toggle-children-btn i').forEach(i => i.className = 'bi bi-chevron-down fs-6');
    });

    document.getElementById('btnCollapseAll')?.addEventListener('click', () => {
        document.querySelectorAll('.children-container').forEach(c => c.classList.add('d-none'));
        document.querySelectorAll('.toggle-children-btn i').forEach(i => i.className = 'bi bi-chevron-right fs-6');
    });

    // 3. Toggle Sub-menu Tree Individu
    document.querySelectorAll('.toggle-children-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const target = document.querySelector(targetId);
            const icon = this.querySelector('i');
            if (target) {
                target.classList.toggle('d-none');
                if (target.classList.contains('d-none')) {
                    icon.className = 'bi bi-chevron-right fs-6';
                } else {
                    icon.className = 'bi bi-chevron-down fs-6';
                }
            }
        });
    });

    // 4. AJAX Toggle Switch Status ON/OFF
    document.querySelectorAll('.menu-toggle-switch').forEach(toggle => {
        toggle.addEventListener('change', function() {
            const menuId = this.getAttribute('data-id');
            fetch(`/dashboard/menu-depan/${menuId}/toggle`, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                }
            })
            .then(res => res.json())
            .then(data => {
                if (!data.success) {
                    alert('Gagal mengubah status menu');
                }
            })
            .catch(() => alert('Terjadi kesalahan jaringan'));
        });
    });

    // 5. Pre-fill Modal Edit
    const editModal = new bootstrap.Modal(document.getElementById('editMenuModal'));
    document.querySelectorAll('.btn-edit-menu').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            document.getElementById('editMenuForm').action = `/dashboard/menu-depan/${id}`;
            document.getElementById('edit_name').value = this.getAttribute('data-name');
            document.getElementById('edit_url').value = this.getAttribute('data-url');
            document.getElementById('edit_parent_id').value = this.getAttribute('data-parent') || '';
            document.getElementById('edit_type').value = this.getAttribute('data-type');
            document.getElementById('edit_target').value = this.getAttribute('data-target');
            document.getElementById('edit_badge_category').value = this.getAttribute('data-badge') || '';
            document.getElementById('edit_icon').value = this.getAttribute('data-icon') || '';
            document.getElementById('edit_is_active').checked = this.getAttribute('data-active') === '1';

            editModal.show();
        });
    });
});
</script>
@endpush
