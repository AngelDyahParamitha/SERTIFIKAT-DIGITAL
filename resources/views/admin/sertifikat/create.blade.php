@extends('admin.layout')

@section('title', 'Tambah Sertifikat')
@section('header', 'Tambah Sertifikat Baru')

@section('content')
<div class="card card-custom p-4">
    <h5 class="fw-semibold mb-3"><i class="bi bi-plus-circle me-2"></i>Tambah Sertifikat</h5>

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <h6 class="alert-heading fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i>Terjadi Kesalahan!</h6>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('sertifikat.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Pegawai</label>
            <select name="id_pengguna" id="id_pengguna" class="form-select" required>
                <option value="" disabled {{ !old('id_pengguna') ? 'selected' : '' }}>Pilih Pegawai</option>
                @foreach($penggunas as $p)
                    <option value="{{ $p->id_pengguna }}" 
                            data-nip="{{ $p->nip }}"
                            {{ old('id_pengguna') == $p->id_pengguna ? 'selected' : '' }}>
                        {{ $p->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">NIP</label>
            <input type="text" name="nip" id="nip" class="form-control" readonly required>
        </div>

        <div class="mb-3">
            <label class="form-label">Nomor Sertifikat</label>
            <input type="text" name="nomor_sertifikat" class="form-control" value="{{ old('nomor_sertifikat') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Sertifikasi</label>
            <input type="text" name="sertifikasi" class="form-control" value="{{ old('sertifikasi') }}" required>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Tanggal Terbit</label>
                <input type="date" name="tgl_terbit" class="form-control" value="{{ old('tgl_terbit') }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Tanggal Kadaluarsa</label>
                <input type="date" name="tgl_kadaluarsa" class="form-control" value="{{ old('tgl_kadaluarsa') }}" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select" required>
                <option value="Aktif" {{ old('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="Kadaluarsa" {{ old('status') == 'Kadaluarsa' ? 'selected' : '' }}>Kadaluarsa</option>
                <option value="Dalam Proses" {{ old('status') == 'Dalam Proses' ? 'selected' : '' }}>Dalam Proses</option>
            </select>
        </div>


        <div class="d-flex justify-content-end mt-4">
            <a href="{{ route('sertifikat.index') }}" class="btn btn-secondary me-2">
                <i class="bi bi-arrow-left"></i> Batal
            </a>
            <button type="submit" class="btn btn-success">
                <i class="bi bi-check-circle"></i> Simpan
            </button>
        </div>
    </form>
</div>
<script>
function updateNip() {
    let select = document.getElementById('id_pengguna');
    let selectedOption = select.options[select.selectedIndex];
    if (selectedOption && !selectedOption.disabled) {
        let nip = selectedOption.getAttribute('data-nip');
        document.getElementById('nip').value = nip ?? '';
    } else {
        document.getElementById('nip').value = '';
    }
}
document.getElementById('id_pengguna').addEventListener('change', updateNip);
window.addEventListener('DOMContentLoaded', updateNip);
</script>

@endsection
