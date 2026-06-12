{{-- resources/views/admin/sertifikat/index.blade.php --}}
@extends('admin.layout')

@section('title', 'Kelola Sertifikat')
@section('header', 'Manajemen Sertifikat')

@section('content')
    <div class="card card-custom p-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-semibold mb-0"><i class="bi bi-award me-2"></i>Daftar Sertifikat</h5>
            <a href="{{ route('sertifikat.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg"></i> Tambah Sertifikat
            </a>
        </div>

        {{-- Filter Section (Manual) --}}
        <div class="card card-body bg-light mb-4 border-0">
            <form action="{{ route('sertifikat.index') }}" method="GET" class="row g-3" id="filterForm">
                {{-- Filter Tahun --}}
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label for="tahun" class="form-label fw-bold small">Tahun</label>
                    <select name="tahun" class="form-select form-select-sm">
                        <option value="">-- Semua --</option>
                        @foreach($years as $year)
                            <option value="{{ $year }}" {{ request('tahun') == $year ? 'selected' : '' }}>{{ $year }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Filter Divisi --}}
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <label for="divisi" class="form-label fw-bold small">Divisi</label>
                    <select name="divisi" class="form-select form-select-sm">
                        <option value="">-- Semua --</option>
                        @foreach($divisis as $div)
                            <option value="{{ $div }}" {{ request('divisi') == $div ? 'selected' : '' }}>{{ $div }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Filter Status --}}
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label for="status" class="form-label fw-bold small">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">-- Semua --</option>
                        <option value="Aktif" {{ request('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="Kadaluarsa" {{ request('status') == 'Kadaluarsa' ? 'selected' : '' }}>Kadaluarsa</option>
                    </select>
                </div>

                {{-- Search --}}
                <div class="col-lg-3 col-md-8 col-sm-6">
                    <label for="search" class="form-label fw-bold small">Pencarian</label>
                    <input type="text" name="search" class="form-control form-control-sm"
                        placeholder="Nama / NIP / Sertifikasi..." value="{{ request('search') }}">
                </div>

                {{-- Action Buttons --}}
                <div class="col-lg-2 col-md-4 col-sm-12 d-flex align-items-end gap-2 mt-md-0 mt-3">
                    <button type="submit" name="export" value="false" class="btn btn-primary btn-sm w-100">
                        <i class="bi bi-search"></i> Filter
                    </button>
                    <a href="{{ route('sertifikat.export_excel', request()->all()) }}" target="_blank"
                        class="btn btn-success btn-sm w-100">
                        <i class="bi bi-file-earmark-spreadsheet"></i> Export
                    </a>
                </div>
            </form>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($sertifikats->isEmpty())
            <div class="alert alert-warning">Belum ada sertifikat terdaftar.</div>
        @else
            {{-- Spinner Loading --}}
            <div id="loadingSpinner" class="text-center py-5 my-4">
                <div class="spinner-border text-info" style="width: 3rem; height: 3rem;" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-3 text-muted fw-medium">Sedang memproses dan menyusun data tabel, mohon tunggu sebentar...</p>
            </div>

            <div class="table-responsive" id="tableContainer" style="display: none;">
                <table class="table table-hover align-middle table-bordered" id="tableSertifikat" style="width: 100%; min-width: max-content;">
                    <thead class="table-light text-nowrap">
                        <tr>
                            <th style="width:50px">No</th>
                            <th>Nama</th>
                            <th>NIP</th>
                            <th>Divisi</th>
                            <th>Sertifikasi</th>
                            <th>Nomor Sertifikat</th>
                            <th>Tgl Terbit</th>
                            <th>Tgl Kadaluarsa</th>
                            <th>Status</th>
                            <th style="min-width:130px;" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sertifikats as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->pengguna->nama ?? '—' }}</td>
                                <td>{{ $item->pengguna->nip ?? '—' }}</td>
                                <td>{{ $item->pengguna->divisi ?? '—' }}</td>
                                <td>{{ $item->sertifikasi }}</td>
                                <td>{{ $item->nomor_sertifikat }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->tgl_terbit)->format('d M Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->tgl_kadaluarsa)->format('d M Y') }}</td>
                                <td>
                                    @if($item->status == 'Aktif')
                                        <span class="badge bg-success rounded-pill">Aktif</span>
                                    @elseif($item->status == 'Kadaluarsa')
                                        <span class="badge bg-danger rounded-pill">Kadaluarsa</span>
                                    @else
                                        <span class="badge bg-secondary rounded-pill">{{ ucfirst($item->status) }}</span>
                                    @endif
                                </td>
                                <td class="text-center text-nowrap">
                                    {{-- Detail --}}
                                    <a href="{{ route('sertifikat.show', ['sertifikat' => $item->id_sertifikat]) }}"
                                        class="btn btn-sm btn-outline-info" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    {{-- Edit --}}
                                    <a href="{{ route('sertifikat.edit', ['sertifikat' => $item->id_sertifikat]) }}"
                                        class="btn btn-sm btn-outline-warning mx-1" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    {{-- Hapus (SweetAlert trigger) --}}
                                    <button class="btn btn-sm btn-outline-danger" onclick="confirmDelete('{{ route('sertifikat.destroy', ['sertifikat' => $item->id_sertifikat]) }}')" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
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
                title: 'Hapus Sertifikat Ini?',
                text: "Data sertifikat akan dihapus secara permanen dan tidak dapat dikembalikan.",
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
            // Setup - add a text input to each footer cell
            $('#tableSertifikat thead tr')
                .clone(true)
                .addClass('filters')
                .appendTo('#tableSertifikat thead');

            var table = $('#tableSertifikat').DataTable({
                orderCellsTop: true,
                scrollX: true, // Kembalikan scrollX
                pageLength: 10,
                lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Semua"]],
                initComplete: function () {
                    var api = this.api();

                    // Sembunyikan spinner dan tampilkan tabel
                    $('#loadingSpinner').hide();
                    $('#tableContainer').fadeIn(400, function() {
                        // KUNCI: Hitung ulang lebar kolom SETELAH tabel terlihat
                        // Ini akan memperbaiki bug garis header yang tidak sejajar
                        api.columns.adjust();
                    });

                    // For each column
                    api.columns().eq(0).each(function (colIdx) {
                        // Set the header cell to contain the input element
                        var cell = $('.filters th').eq(
                            $(api.column(colIdx).header()).index()
                        );
                        var title = $(cell).text();

                        // Skip 'Aksi' column (last one) or 'No'
                        if (title.trim() === 'Aksi' || title.trim() === 'No') {
                            $(cell).html('');
                            return;
                        }

                        // Create select input dengan min-width agar tidak terpotong
                        var select = $('<select class="form-select form-select-sm" style="min-width: 120px;"><option value="">Semua</option></select>')
                            .appendTo($(cell).empty())
                            .on('change', function () {
                                var val = $.fn.dataTable.util.escapeRegex(
                                    $(this).val()
                                );

                                api
                                    .column(colIdx)
                                    .search(val ? '^' + val + '$' : '', true, false)
                                    .draw();
                            });

                        // Add distinct values to select
                        api.column(colIdx).data().unique().sort().each(function (d, j) {
                            // Strip HTML tags for cleaner values
                            var cleanVal = $('<div>').html(d).text();
                            if (cleanVal.trim() !== "") {
                                select.append('<option value="' + cleanVal + '">' + cleanVal + '</option>');
                            }
                        });
                    });
                }
            });
        });
    </script>
@endsection