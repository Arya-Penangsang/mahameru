@extends('layouts.admin')

@section('title', 'Buku Tamu Digital')
@section('page_title', 'Buku Tamu & Pengunjung Portal')

@section('content')
<div class="card card-custom bg-white p-3 mb-4">
    <form action="{{ route('admin.visitor.index') }}" method="GET" class="row g-2">
        <div class="col-md-6">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                <input type="text" name="q" class="form-control form-control-sm" placeholder="Cari nama, email, instansi, atau tujuan..." value="{{ request('q') }}">
                <button class="btn btn-secondary btn-sm" type="submit">Cari</button>
            </div>
        </div>
    </form>
</div>

<div class="card card-custom bg-white overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nama Pengunjung</th>
                    <th>Kontak</th>
                    <th>Instansi / Alamat</th>
                    <th>Tujuan Kunjungan</th>
                    <th>Waktu Hadir</th>
                    <th>IP Address</th>
                </tr>
            </thead>
            <tbody>
                @forelse($visitors as $index => $v)
                    <tr>
                        <td class="text-muted">{{ $visitors->firstItem() + $index }}</td>
                        <td class="fw-bold text-dark">{{ $v->nama }}</td>
                        <td>
                            <small class="text-muted d-block">{{ $v->email }}</small>
                            <small class="text-muted">{{ $v->no_hp ?? '-' }}</small>
                        </td>
                        <td><small>{{ $v->alamat ?? '-' }}</small></td>
                        <td>
                            <small class="text-secondary text-truncate d-block" style="max-width: 250px;" title="{{ $v->tujuan }}">
                                {{ $v->tujuan ?? '-' }}
                            </small>
                        </td>
                        <td><small>{{ $v->created_at->translatedFormat('d M Y, H:i') }} WIB</small></td>
                        <td><span class="badge bg-light text-muted border font-monospace">{{ $v->ip_address ?? '-' }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Belum ada catatan buku tamu.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($visitors->hasPages())
        <div class="card-footer bg-white border-top py-3 d-flex justify-content-center">
            {{ $visitors->links() }}
        </div>
    @endif
</div>
@endsection
