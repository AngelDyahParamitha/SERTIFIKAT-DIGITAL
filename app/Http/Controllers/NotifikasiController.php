<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use App\Models\Sertifikat;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    public function index()
    {
        $notifikasi = Notifikasi::with('sertifikat')->get();
        return view('admin.notifikasi.index', compact('notifikasi'));
    }


    public function destroy($id)
    {
        $notifikasi = Notifikasi::findOrFail($id);
        $notifikasi->delete();
        return redirect()->route('notifikasi.index')->with('success', 'Notifikasi berhasil dihapus');
    }
}
