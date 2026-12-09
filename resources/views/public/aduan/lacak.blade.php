@extends('layouts.public')

@section('title', 'Pelacakan Status Pengaduan | MAHAMERU')

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('aduan.create') }}" class="text-decoration-none">Pengaduan</a></li>
            <li class="breadcrumb-item active">Lacak Tiket</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Search Box -->
            <div class="card card-custom bg-white p-4 shadow-sm mb-4">
                <h4 class="fw-bold mb-2 text-center"><i class="bi bi-search text-primary me-2"></i> Lacak Status Tiket Pengaduan</h4>
                <p class="text-muted small text-center mb-4">Masukkan nomor tiket yang Anda dapatkan saat mengajukan pengaduan untuk melihat progres tindak lanjut petugas.</p>

                <form action="{{ route('aduan.lacak') }}" method="GET" class="d-flex gap-2">
                    <input type="text" name="tiket" class="form-control form-control-lg text-uppercase" placeholder="Contoh: ADU-20261027-ABCD" value="{{ request('tiket') }}" required>
                    <button type="submit" class="btn btn-primary px-4 fw-semibold flex-shrink-0">
                        Cek Status
                    </button>
                </form>
            </div>

            <!-- Result -->
            @if(request()->filled('tiket'))
                @if($aduan)
                    <div class="card card-custom bg-white p-4 shadow-sm mb-4">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 border-bottom pb-3 mb-3">
                            <div>
                                <small class="text-muted d-block">Nomor Tiket</small>
                                <span class="fw-bold fs-5 text-primary">{{ $aduan->tiket }}</span>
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
                                    Status: {{ $aduan->status }}
                                </span>
                            </div>
                        </div>

                        <div class="mb-4">
                            <h5 class="fw-bold mb-1">{{ $aduan->judul }}</h5>
                            <small class="text-muted">Diajukan oleh <strong>{{ $aduan->nama }}</strong> pada {{ $aduan->created_at->translatedFormat('d F Y, H:i') }} WIB</small>
                            <div class="p-3 bg-light rounded-3 mt-3 text-secondary">
                                {{ $aduan->deskripsi }}
                            </div>
                        </div>

                        <!-- Timeline Progres -->
                        <h6 class="fw-bold text-muted text-uppercase small mb-3" style="letter-spacing: 0.05em;">Riwayat Tindak Lanjut Petugas</h6>
                        @if($aduan->timelines->isNotEmpty())
                            <div class="border-start border-3 border-primary ps-3 ms-2 mb-3">
                                @foreach($aduan->timelines as $t)
                                    <div class="position-relative mb-4">
                                        <div class="fw-bold small text-dark">
                                            {{ $t->user->name ?? 'Sistem / Administrator' }}
                                        </div>
                                        <small class="text-muted d-block mb-1">{{ $t->created_at->translatedFormat('d F Y, H:i') }} WIB</small>
                                        <div class="p-2 bg-light rounded small text-secondary">
                                            {{ $t->pesan }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-muted small">Belum ada catatan tindak lanjut dari petugas.</p>
                        @endif
                    </div>
                @else
                    <div class="alert alert-warning text-center rounded-3 p-4 shadow-sm">
                        <i class="bi bi-exclamation-triangle fs-3 d-block mb-2"></i>
                        <h6 class="fw-bold mb-1">Tiket Tidak Ditemukan</h6>
                        <p class="small text-muted mb-0">Nomor tiket <strong>{{ request('tiket') }}</strong> tidak ditemukan dalam sistem. Pastikan Anda memasukkan kode dengan benar.</p>
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
