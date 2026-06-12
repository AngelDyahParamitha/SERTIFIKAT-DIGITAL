<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use App\Models\Sertifikat;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SertifikatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Sertifikat::with('pengguna');

        // Filter: Tahun (berdasarkan tgl_terbit)
        if ($request->has('tahun') && $request->tahun != '') {
            $query->whereYear('tgl_terbit', $request->tahun);
        }

        // Filter: Status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status); // Nilai: 'Aktif' atau 'Kadaluarsa'
        }

        // Filter: Divisi (via relasi pengguna)
        if ($request->has('divisi') && $request->divisi != '') {
            $query->whereHas('pengguna', function ($q) use ($request) {
                $q->where('divisi', $request->divisi);
            });
        }

        // Filter: Search (Pencarian NIP, Nama, Sertifikasi, Nomor)
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_sertifikat', 'like', "%{$search}%")
                    ->orWhere('sertifikasi', 'like', "%{$search}%")
                    ->orWhereHas('pengguna', function ($subQ) use ($search) {
                        $subQ->where('nama', 'like', "%{$search}%")
                            ->orWhere('nip', 'like', "%{$search}%")
                            ->orWhere('kompetensi', 'like', "%{$search}%");
                    });
            });
        }

        // Handle Export CSV
        if ($request->has('export') && $request->export == 'true') {
            return $this->exportCsv($query->get());
        }

        // Get Data (Pagination bisa ditambahkan jika perlu, saat ini get all)
        $sertifikats = $query->get();

        // Data untuk dropdown filter
        $years = Sertifikat::selectRaw('YEAR(tgl_terbit) as year')->distinct()->orderBy('year', 'desc')->pluck('year');
        $divisis = Pengguna::select('divisi')->distinct()->whereNotNull('divisi')->pluck('divisi');

        return view('admin.sertifikat.index', compact('sertifikats', 'years', 'divisis'));
    }

    private function exportCsv($data)
    {
        $fileName = 'sertifikat_export_' . date('Y-m-d_H-i-s') . '.csv';
        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $columns = ['No', 'Nama', 'NIP', 'Divisi', 'Sertifikasi', 'Nomor Sertifikat', 'Tgl Terbit', 'Tgl Kadaluarsa', 'Status'];

        $callback = function () use ($data, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($data as $index => $item) {
                $row = [
                    $index + 1,
                    $item->pengguna->nama ?? '-',
                    $item->pengguna->nip ?? '-',
                    $item->pengguna->divisi ?? '-',
                    $item->sertifikasi,
                    "'" . $item->nomor_sertifikat, // Force string in Excel to avoid scientific notation
                    $item->tgl_terbit,
                    $item->tgl_kadaluarsa,
                    $item->status
                ];
                fputcsv($file, $row);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }


    public function exportExcel(Request $request)
    {
        $query = Sertifikat::with('pengguna');

        // Filter: Tahun
        if ($request->has('tahun') && $request->tahun != '') {
            $query->whereYear('tgl_terbit', $request->tahun);
        }

        // Filter: Status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Filter: Divisi
        if ($request->has('divisi') && $request->divisi != '') {
            $query->whereHas('pengguna', function ($q) use ($request) {
                $q->where('divisi', $request->divisi);
            });
        }

        // Filter: Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_sertifikat', 'like', "%{$search}%")
                    ->orWhere('sertifikasi', 'like', "%{$search}%")
                    ->orWhereHas('pengguna', function ($subQ) use ($search) {
                        $subQ->where('nama', 'like', "%{$search}%")
                            ->orWhere('nip', 'like', "%{$search}%")
                            ->orWhere('kompetensi', 'like', "%{$search}%");
                    });
            });
        }

        $sertifikats = $query->get();

        return response(view('admin.sertifikat.excel', compact('sertifikats')))
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename="sertifikat_export_' . date('Y-m-d') . '.xls"');
    }

    public function create()
    {
        $penggunas = Pengguna::all(); // ambil semua pengguna
        return view('admin.sertifikat.create', compact('penggunas'));
    }


    // ✅ Simpan Data Sertifikat
    public function store(Request $request)
    {
        $request->validate([
            'id_pengguna'      => 'required|exists:pengguna,id_pengguna',
            'nomor_sertifikat' => 'required|unique:sertifikat,nomor_sertifikat',
            'sertifikasi'      => 'required',
            'tgl_terbit'       => 'required|date',
            'tgl_kadaluarsa'   => 'required|date|after_or_equal:tgl_terbit',
            'status'           => 'required|in:Aktif,Kadaluarsa,Dalam Proses'
        ]);

        $data = $request->all();

        Sertifikat::create($data);

        return redirect()->route('sertifikat.index')
            ->with('success', 'Sertifikat berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Sertifikat $sertifikat)
    {
        $sertifikat->load('pengguna'); // load relasi juga
        return view('admin.sertifikat.show', compact('sertifikat'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $sertifikat = Sertifikat::findOrFail($id);
        $penggunas = Pengguna::all();
        return view('admin.sertifikat.edit', compact('sertifikat', 'penggunas'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_pengguna'      => 'required|exists:pengguna,id_pengguna',
            'nomor_sertifikat' => 'required',
            'sertifikasi'      => 'required',
            'tgl_terbit'       => 'required|date',
            'tgl_kadaluarsa'   => 'required|date|after_or_equal:tgl_terbit',
            'status'           => 'required|in:Aktif,Kadaluarsa,Dalam Proses'
        ]);

        $sertifikat = Sertifikat::findOrFail($id);
        $data = $request->all();

        $sertifikat->update($data);

        return redirect()->route('sertifikat.index')->with('success', 'Data sertifikat berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $sertifikat = Sertifikat::findOrFail($id);

        $sertifikat->delete();

        return redirect()->route('sertifikat.index')->with('success', 'Sertifikat berhasil dihapus.');
    }

}
