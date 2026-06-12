@extends('admin.layout')

@section('title', 'Data Notifikasi')
@section('header', 'Data Notifikasi')

@section('content')
    <div class="card card-custom p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-semibold"><i class="bi bi-bell me-2"></i>Daftar Notifikasi</h5>
        </div>

        @if(session('success'))
            <div class="alert alert-success mb-3">{{ session('success') }}</div>
        @endif

        <table id="myTable" class="table table-hover text-nowrap w-100">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Pegawai</th>
                    <th>Email Tujuan</th>
                    <th>Sertifikat</th>
                    <th>Isi Pesan</th>
                    <th>Status Kirim</th>
                    <th>Tanggal Kirim</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($notifikasi as $n)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $n->judul }}</td>
                        <td>{{ $n->sertifikat->pengguna->nama ?? '—' }}</td>
                        <td>{{ $n->sertifikat->pengguna->email ?? '—' }}</td>
                        <td>{{ $n->sertifikat->sertifikasi ?? '—' }}</td>
                        <td>
                            <small class="text-muted">{{ Str::limit($n->isi_pesan, 50) }}</small>
                        </td>
                        <td>
                            <span class="badge rounded-pill
                                    @if($n->status_kirim == 'Terkirim') bg-success
                                    @elseif($n->status_kirim == 'Menunggu') bg-warning text-white
                                    @else bg-danger @endif">
                                {{ $n->status_kirim }}
                            </span>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($n->tanggal_kirim)->format('d/m/Y H:i') }}</td>
                        <td class="text-center">
                            <form action="{{ route('notifikasi.destroy', $n->id_notifikasi) }}" method="POST"
                                onsubmit="return confirm('Hapus notifikasi ini?')">

                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#myTable').DataTable({
            scrollX: true,
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json',
            }
        });
    });
</script>
@endsection