@extends('layouts.admin')

@section('title', 'Tindak Lanjut Aduan #' . $aduan->tiket)
@section('page_title', 'Tindak Lanjut Tiket Pengaduan')

@section('content')
<div class="row g-4">
    <!-- Detail Aduan -->
    <div class="col-lg-7">
        <div class="card card-custom bg-white p-4 mb-4">
            <div class="d-flex align-items-center justify-content-between border-bottom pb-3 mb-3">
                <div>
                    <small class="text-muted d-block">Nomor Tiket</small>
                    <span class="fw-bold fs-5 text-primary font-monospace">{{ $aduan->tiket }}</span>
                </div>
                <div>
                    @php
                        $badgeClass = match($aduan->status) {
                            'menunggu' => 'bg-warning text-dark',
                            'diproses' => 'bg-info text-dark',
                            'selesai' => 'bg-success',
                            'ditolak' => 'bg-danger',
                            default => 'bg-secondary'
                        };
                    @endphp
                    <span class="badge {{ $badgeClass }} px-3 py-2 rounded-pill text-uppercase">
                        {{ $aduan->status }}
                    </span>
                </div>
            </div>

            <h5 class="fw-bold mb-3">{{ $aduan->judul }}</h5>

            <div class="mb-4">
                <h6 class="fw-bold text-muted text-uppercase small" style="letter-spacing: 0.05em;">Rincian Pengaduan / Permohonan</h6>
                <div class="p-3 bg-light rounded-3 text-secondary lh-base" style="white-space: pre-line;">
                    {{ $aduan->deskripsi }}
                </div>
            </div>

            <h6 class="fw-bold text-muted text-uppercase small mb-2" style="letter-spacing: 0.05em;">Data Identitas Pelapor</h6>
            <table class="table table-bordered table-striped small align-middle mb-0">
                <tbody>
                    <tr>
                        <th style="width: 30%;" class="bg-light">Nama Pelapor</th>
                        <td>{{ $aduan->nama }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Email</th>
                        <td><a href="mailto:{{ $aduan->email }}" class="text-decoration-none">{{ $aduan->email }}</a></td>
                    </tr>
                    <tr>
                        <th class="bg-light">No. WhatsApp / HP</th>
                        <td>{{ $aduan->no_hp ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Tanggal Diajukan</th>
                        <td>{{ $aduan->created_at->translatedFormat('d F Y, H:i') }} WIB</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Riwayat Timeline -->
        <div class="card card-custom bg-white p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-clock-history text-primary me-2"></i> Riwayat Progres Penanganan</h6>

            @if($aduan->timelines->isNotEmpty())
                <div class="border-start border-3 border-primary ps-3 ms-2">
                    @foreach($aduan->timelines as $t)
                        <div class="position-relative mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-bold small text-dark">{{ $t->user->name ?? 'Sistem' }}</span>
                                <span class="badge bg-light text-muted border" style="font-size: 0.65rem;">
                                    Status: {{ ucfirst($t->status_perubahan ?? '-') }}
                                </span>
                            </div>
                            <small class="text-muted d-block mb-2">{{ $t->created_at->translatedFormat('d F Y, H:i') }} WIB</small>
                            <div class="p-3 bg-light rounded-3 small text-secondary">
                                {{ $t->pesan }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-muted small mb-0">Belum ada riwayat tanggapan.</p>
            @endif
        </div>
    </div>

    <!-- Form Tanggapan -->
    <div class="col-lg-5">
        <div class="card card-custom bg-white p-4 mb-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-reply text-primary me-2"></i> Kirim Tanggapan & Perbarui Status</h6>

            <form action="{{ route('admin.aduan.tanggapi', $aduan->id) }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Ubah Status Tiket <span class="text-danger">*</span></label>
                    <select name="status" class="form-select" required>
                        <option value="diproses" {{ $aduan->status === 'diproses' ? 'selected' : '' }}>Diproses (Sedang diteliti/disiapkan)</option>
                        <option value="selesai" {{ $aduan->status === 'selesai' ? 'selected' : '' }}>Selesai (Sudah terjawab / berkas diberikan)</option>
                        <option value="ditolak" {{ $aduan->status === 'ditolak' ? 'selected' : '' }}>Ditolak (Tidak memenuhi syarat / bukan kewenangan)</option>
                        <option value="menunggu" {{ $aduan->status === 'menunggu' ? 'selected' : '' }}>Menunggu (Pending)</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-semibold">Catatan / Jawaban Tanggapan <span class="text-danger">*</span></label>
                    <textarea name="pesan" class="form-control" rows="5" placeholder="Tuliskan jawaban resmi, instruksi pengambilan berkas, atau alasan penolakan..." required>{{ old('pesan') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 rounded-pill fw-semibold shadow-sm">
                    <i class="bi bi-check-circle me-1"></i> Simpan & Kirim Tanggapan
                </button>
            </form>
        </div>

        <div class="text-center">
            <a href="{{ route('admin.aduan.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-4">
                &larr; Kembali ke Daftar Pengaduan
            </a>
        </div>
    </div>
</div>
@endsection
