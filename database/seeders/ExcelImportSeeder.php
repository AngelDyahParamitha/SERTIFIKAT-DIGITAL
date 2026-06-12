<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Pengguna;
use App\Models\Sertifikat;
use Illuminate\Support\Facades\File;

class ExcelImportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jsonPath = database_path('seeders/data_import.json');

        if (!File::exists($jsonPath)) {
            $this->command->error("File not found: $jsonPath");
            return;
        }

        $json = File::get($jsonPath);
        $data = json_decode($json, true);

        if (!$data) {
            $this->command->error("Invalid JSON data.");
            return;
        }

        $this->command->info('Start importing data...');

        foreach ($data as $item) {
            $userData = $item['user'];
            $certData = $item['certificate'];

            // Create or Update User
            // Assuming NIP is unique identifier
            $pengguna = Pengguna::firstOrCreate(
                ['nip' => $userData['nip']],
                [
                    'nama' => $userData['nama'],
                    'divisi' => $userData['divisi'],
                    'kompetensi' => $userData['kompetensi'],
                    'email' => $userData['email'],
                    'no_hp' => $userData['no_hp'],
                    'foto' => $userData['foto'],
                ]
            );

            // Create Certificate
            // Check if certificate already exists to avoid duplicates
            // Assuming nomor_sertifikat should be unique, but let's be safe.
            // If exists, strictly speaking we might want to update it or skip.
            // Let's firstOrCreate based on nomor_sertifikat

            Sertifikat::firstOrCreate(
                ['nomor_sertifikat' => $certData['nomor_sertifikat']],
                [
                    'id_pengguna' => $pengguna->id_pengguna,
                    'sertifikasi' => $certData['sertifikasi'],
                    'tgl_terbit' => $certData['tgl_terbit'],
                    'tgl_kadaluarsa' => $certData['tgl_kadaluarsa'],
                    'status' => $certData['status'],
                    'lembaga' => $certData['lembaga'],
                    'bidang' => $certData['bidang'],
                    'level' => $certData['level'],
                    'keterangan' => $certData['keterangan'],
                    'foto' => $certData['foto'],
                ]
            );
        }

        $this->command->info('Data imported successfully!');
    }
}
