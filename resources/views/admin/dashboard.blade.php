@extends('admin.layout')

@section('title', 'Dashboard | Monitoring Sertifikasi Digital')
@section('header', 'Dashboard Admin')

@section('content')

    {{-- ALERT WELCOME --}}
    <div class="alert alert-info border-0 shadow-sm d-flex align-items-center gap-3">
        <i class="bi bi-stars fs-4"></i>
        <div>
            <strong>Selamat datang!</strong> di Sistem Monitoring Sertifikasi Digital.
        </div>
    </div>


    {{-- ====================== --}}
{{-- 2 KARTU MENU NAVIGASI --}}
{{-- ====================== --}}
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card card-custom h-100 position-relative overflow-hidden">
            <div class="card-body text-center p-4">
                <div class="mb-3 text-success">
                    <i class="bi bi-award-fill display-4"></i>
                </div>
                <h5 class="card-title fw-bold">Sertifikat Kompetensi</h5>
                <p class="text-muted small">Manajemen sertifikasi digital</p>
                <a href="{{ route('sertifikat.index') }}" class="btn btn-success w-100 stretched-link">
                    Kelola
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card card-custom h-100 position-relative overflow-hidden">
            <div class="card-body text-center p-4">
                <div class="mb-3 text-warning">
                    <i class="bi bi-bell-fill display-4"></i>
                </div>
                <h5 class="card-title fw-bold">Notifikasi</h5>
                <p class="text-muted small">Kirim & pantau notifikasi</p>
                <a href="{{ route('notifikasi.index') }}"
                    class="btn btn-warning text-white w-100 stretched-link">
                    Kelola
                </a>
            </div>
        </div>
    </div>
</div>




    {{-- ================================================= --}}
    {{-- STATISTIK RINGKAS (TOTAL PENGGUNA, SERTIFIKAT DLL) --}}
    {{-- ================================================= --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card card-custom p-3 shadow-sm border-0">
                <h6 class="fw-semibold text-muted">Total Pegawai</h6>
                <h3 class="fw-bold">{{ $totalPengguna }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-custom p-3 shadow-sm border-0">
                <h6 class="fw-semibold text-muted">Total Sertifikat</h6>
                <h3 class="fw-bold">{{ $totalSertifikat }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-custom p-3 shadow-sm border-0">
                <h6 class="fw-semibold text-muted">Sertifikat Kadaluarsa</h6>
                <h3 class="fw-bold text-danger">{{ $sertifikatKadaluarsa }}</h3>
            </div>
        </div>

    </div>










    {{-- ====================== --}}
    {{-- NOTIFIKASI TERBARU --}}
    {{-- ====================== --}}
    <div class="card card-custom p-4">
        <h5 class="fw-semibold mb-3"><i class="bi bi-bell me-2"></i>Notifikasi Terbaru</h5>

        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Sertifikat</th>
                    <th>Tanggal Kirim</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($notifikasiTerbaru as $n)
                    <tr>
                        <td>{{ $n->judul }}</td>
                        <td>{{ $n->sertifikat->sertifikasi ?? '—' }}</td>
                        <td>{{ \Carbon\Carbon::parse($n->tanggal_kirim)->format('d M Y') }}</td>
                        <td>
                            @if($n->status_kirim == 'Terkirim')
                                <span class="badge bg-success">Terkirim</span>
                            @elseif($n->status_kirim == 'Gagal')
                                <span class="badge bg-danger">Gagal</span>
                            @elseif($n->status_kirim == 'Menunggu')
                                <span class="badge bg-warning text-white">Menunggu</span>
                            @else
                                <span class="badge bg-secondary">{{ ucfirst($n->status_kirim) }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">Tidak ada notifikasi terbaru</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection



