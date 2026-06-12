{{-- resources/views/admin/pengguna/index.blade.php --}}
@extends('admin.layout')

@section('title', 'Daftar Pegawai')
@section('header', 'Manajemen Pegawai')

@section('content')
    <div class="card card-custom p-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-semibold mb-0"><i class="bi bi-people me-2"></i>Daftar Pegawai</h5>
            <a href="{{ route('pengguna.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg"></i> Tambah Pegawai
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($penggunas->isEmpty())
            <div class="alert alert-warning">Belum ada pengguna terdaftar.</div>
        @else
            {{-- Spinner Loading --}}
            <div id="loadingSpinner" class="text-center py-5 my-4">
                <div class="spinner-border text-info" style="width: 3rem; height: 3rem;" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-3 text-muted fw-medium">Sedang memproses data pegawai, mohon tunggu sebentar...</p>
            </div>

            <div class="table-responsive" id="tableContainer" style="display: none;">
                <table class="table table-hover align-middle table-bordered" id="tablePegawai" style="width: 100%;">
                    <thead class="table-light text-nowrap">
                        <tr>
                            <th style="width:50px">No</th>
                            <th>Nama</th>
                            <th>NIP</th>
                            <th>Kompetensi</th>
                            <th>Divisi</th>
                            <th>Email</th>
                            <th>No HP</th>
                            <th style="width:160px" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($penggunas as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->nip }}</td>
                                <td>{{ $item->kompetensi }}</td>
                                <td>{{ $item->divisi }}</td>
                                <td>{{ $item->email }}</td>
                                <td>{{ $item->no_hp ?? '-' }}</td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        {{-- Detail --}}
                                        <a href="{{ route('pengguna.show', ['pengguna' => $item->id_pengguna]) }}"
                                            class="btn btn-sm btn-outline-info" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        {{-- Edit --}}
                                        <a href="{{ route('pengguna.edit', ['pengguna' => $item->id_pengguna]) }}"
                                            class="btn btn-sm btn-outline-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        {{-- Hapus (SweetAlert trigger) --}}
                                        <button class="btn btn-sm btn-outline-danger" onclick="confirmDelete('{{ route('pengguna.destroy', ['pengguna' => $item->id_pengguna]) }}')" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Form Global untuk Hapus Data --}}
            <form id="globalDeleteForm" method="POST" style="display: none;">
                @csrf
                @method('DELETE')
            </form>
        @endif
    </div>
@endsection

@section('scripts')
    <script>
        // Fungsi SweetAlert untuk Konfirmasi Hapus
        function confirmDelete(url) {
            Swal.fire({
                title: 'Hapus Pegawai Ini?',
                text: "Data pegawai akan dihapus secara permanen dan tidak dapat dikembalikan.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#globalDeleteForm').attr('action', url).submit();
                }
            })
        }

        $(document).ready(function () {
            $('#tablePegawai').DataTable({
                scrollX: true, // Mengaktifkan scroll horizontal khusus untuk tabel agar Search tidak ikut tergeser
                pageLength: 10,
                lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Semua"]],
                initComplete: function () {
                    var api = this.api();
                    
                    // Sembunyikan spinner dan tampilkan tabel
                    $('#loadingSpinner').hide();
                    $('#tableContainer').fadeIn(400, function() {
                        // Sesuaikan ulang lebar kolom setelah animasi selesai
                        api.columns.adjust();
                    });
                }
            });
        });
    </script>
@endsection