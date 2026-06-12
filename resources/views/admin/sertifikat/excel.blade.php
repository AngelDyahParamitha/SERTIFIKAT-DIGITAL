<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #000000;
            padding: 8px;
            font-family: Arial, sans-serif;
            vertical-align: middle;
        }

        th {
            background-color: #37C3D9;
            /* The requested Cyan/Greenish color */
            color: #ffffff;
            font-weight: bold;
            text-align: center;
            height: 40px;
        }

        td {
            text-align: left;
        }

        /* Zebra striping for readability */
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
    </style>
</head>

<body>
    <table>
        <thead>
            <tr>
                <th style="width: 50px;">No</th>
                <th style="width: 200px;">Nama</th>
                <th style="width: 150px;">NIP</th>
                <th style="width: 150px;">Divisi</th>
                <th style="width: 200px;">Sertifikasi</th>
                <th style="width: 200px;">Nomor Sertifikat</th>
                <th style="width: 100px;">Tgl Terbit</th>
                <th style="width: 100px;">Tgl Kadaluarsa</th>
                <th style="width: 100px;">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sertifikats as $index => $sertifikat)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td>{{ $sertifikat->pengguna->nama ?? '-' }}</td>
                    <td>{{ $sertifikat->pengguna->nip ?? '-' }}</td>
                    <td>{{ $sertifikat->pengguna->divisi ?? '-' }}</td>
                    <td>{{ $sertifikat->sertifikasi }}</td>
                    <td>{{ $sertifikat->nomor_sertifikat }}</td>
                    <td>{{ \Carbon\Carbon::parse($sertifikat->tgl_terbit)->format('d-m-Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($sertifikat->tgl_kadaluarsa)->format('d-m-Y') }}</td>
                    <td style="text-align: center;">
                        @if($sertifikat->tgl_kadaluarsa < now())
                            Expired
                        @else
                            Aktif
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>