<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7fc;
            margin: 0;
            padding: 20px;
        }
        .container {
            background-color: #ffffff;
            border-radius: 8px;
            padding: 30px;
            max-width: 600px;
            margin: 0 auto;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        h2 {
            color: #ef4444;
            margin-top: 0;
        }
        .details {
            background-color: #f8fafc;
            border-left: 4px solid #37C3D9;
            padding: 15px;
            margin: 20px 0;
        }
        .footer {
            margin-top: 30px;
            font-size: 12px;
            color: #64748b;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Peringatan: Sertifikat Hampir Kedaluwarsa</h2>
        <p>Halo <strong>{{ $sertifikat->pengguna->nama ?? 'Pegawai' }}</strong>,</p>
        <p>Sistem kami mendeteksi bahwa sertifikat kompetensi Anda akan kedaluwarsa dalam waktu <strong>{{ $jenis_notifikasi }}</strong>.</p>
        
        <div class="details">
            <p><strong>Nama Pegawai:</strong> {{ $sertifikat->pengguna->nama ?? 'Data tidak ditemukan' }}</p>
            <p><strong>Sertifikasi/Kompetensi:</strong> {{ $sertifikat->sertifikasi }}</p>
            <p><strong>Tanggal Berakhir:</strong> {{ \Carbon\Carbon::parse($sertifikat->tgl_kadaluarsa)->format('d F Y') }}</p>
        </div>

        <p>Mohon segera tindak lanjuti untuk proses perpanjangan atau pembaruan sertifikasi pegawai yang bersangkutan.</p>
        
        <div class="footer">
            <p>Email ini dikirim secara otomatis oleh Sistem Sertifikat Manager.<br>
            Harap tidak membalas email ini.</p>
        </div>
    </div>
</body>
</html>
