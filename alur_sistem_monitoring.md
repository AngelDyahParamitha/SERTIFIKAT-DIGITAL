# 📄 Arsitektur & Alur Kerja Sistem: Monitoring Sertifikat Digital
*Aplikasi Pemantauan Masa Aktif Sertifikasi Pegawai - PLN Batam*

Dokumen ini menjelaskan secara menyeluruh tentang bagaimana aplikasi **Sertifikat Manager** bekerja, mulai dari teknologi yang digunakan, hubungan antar-data di database, alur kerja otomatisasi pengiriman notifikasi di latar belakang, hingga **lokasi spesifik file kodingan** di dalam folder proyek Anda.

---

## 🛠️ 1. Arsitektur & Teknologi (Tech Stack)

Aplikasi ini dibangun menggunakan arsitektur modern berbasis PHP dengan framework **Laravel 11**, yang dirancang untuk efisiensi performa dan skalabilitas tinggi.

| Komponen | Teknologi | Keterangan |
| :--- | :--- | :--- |
| **Backend Framework** | Laravel 11 (PHP 8.2+) | Mengatur logika bisnis, perutean (routing), manajemen sesi, keamanan, database ORM, dan sistem penjadwalan (*scheduler*). |
| **Frontend Framework** | Blade Templating & Bootstrap 5 | Menghasilkan antarmuka pengguna (UI) yang responsif, modern, dan dinamis di komputer maupun ponsel. |
| **PWA (Progressive Web App)** | Service Worker (`sw.js`) & Web Manifest | Memungkinkan aplikasi untuk diinstal langsung ke perangkat Android, iOS, atau Windows layaknya aplikasi native (Desktop/Ponsel). |
| **Interactive UI Elements** | jQuery, DataTables, & SweetAlert2 | Menyediakan fitur pencarian instan pada tabel, sortir data secara dinamis, dan pop-up konfirmasi yang estetik. |
| **Database** | MySQL (MariaDB) | Tempat penyimpanan terpusat data admin, pegawai, detail sertifikat, status notifikasi, dan token push subscription. |
| **Email Protocol** | SMTP (Simple Mail Transfer Protocol) | Terkoneksi ke Gmail API untuk mengirim pesan peringatan resmi kepada pegawai yang bersangkutan secara otomatis. |
| **Push Protocol** | Web Push API via VAPID | Mengirimkan notifikasi *real-time* ke browser/perangkat admin secara instan tanpa perlu memuat ulang halaman web. |

---

## 📊 2. Struktur Data & Relasi Database (ERD Logic)

Sistem mengelola lima entitas data utama yang saling terhubung untuk memastikan integritas data terjamin:

1. **Admin (`admin`)**: Menyimpan data login pengguna pengelola sistem (nama, email, password terenkripsi).
2. **Pegawai (`pengguna`)**: Menyimpan profil pegawai PLN Batam (nama, NIP, kompetensi utama, divisi, email, nomor HP, foto).
3. **Sertifikat (`sertifikat`)**: Menyimpan sertifikat kompetensi yang dimiliki oleh pegawai (nomor, nama sertifikasi, lembaga penerbit, tanggal terbit, tanggal kadaluarsa, status aktif, file/foto sertifikat).
4. **Notifikasi (`notifikasi`)**: Log/riwayat pengiriman notifikasi (judul peringatan, pesan, status pengiriman, waktu kirim).
5. **Push Subscription (`push_subscriptions`)**: Menyimpan token enkripsi unik browser admin yang memberikan izin notifikasi, digunakan sebagai alamat pengiriman push notification *real-time*.

### Hubungan Relasi Data (Database Relationship):
* **Satu Pegawai** dapat memiliki **Banyak Sertifikat** (*One-to-Many*).
* **Satu Sertifikat** diasosiasikan kepada **Satu Pegawai** (*Many-to-One*).
* **Satu Sertifikat** dapat memicu **Beanyak Notifikasi** log seiring berjalannya waktu (H-30, H-14, H-7, H-1) (*One-to-Many*).

---

## 🔄 3. Diagram Alur Kerja Sistem (System Workflow Diagram)

Berikut adalah visualisasi alur kerja aplikasi, mulai dari pengelolaan data hingga jalannya sistem otomatisasi pengiriman notifikasi harian:

```mermaid
graph TD
    A[Start: Akses Aplikasi] --> B{Apakah Sudah Login?}
    B -- Belum --> C[Halaman Login Admin]
    C -->|Input Email & Password| D{Validasi Akun}
    D -- Salah --> C
    D -- Benar --> E[Masuk ke Dashboard Utama]
    
    B -- Sudah --> E
    
    E --> F[1. Menu Kelola Pegawai]
    E --> G[2. Menu Kelola Sertifikat]
    E --> H[3. Menu Log Notifikasi]
    
    %% Alur Kelola Pegawai
    F --> F1[Input/Edit/Hapus Pegawai]
    F1 --> F2[Simpan Database & Foto ke Storage]
    
    %% Alur Kelola Sertifikat
    G --> G1[Input/Edit/Hapus Sertifikat]
    G1 --> G2[Pilih Pegawai Pemilik]
    G2 --> G3[Sistem Otomatis deteksi Status Aktif/Kadaluarsa]
    G3 --> G4[Fitur Export: Unduh File CSV / Excel]
    
    %% Alur Background Scheduler
    E --> I[4. Sistem Otomatisasi Terjadwal / Cron Job]
```

---

## 📧 4. Mekanisme & Alur Pengiriman Notifikasi Otomatis (Harian Jam 08:00 WIB)

Fitur paling krusial pada aplikasi ini adalah pengawasan digital (*digital monitoring*) yang berjalan di belakang layar (*background task*). Sistem akan mengecek database secara mandiri dan mengirimkan notifikasi pada periode yang ditentukan.

### Diagram Alur Scheduler Notifikasi:

```mermaid
graph TD
    Start[Jadwal Harian: Pukul 08:00 WIB] --> Query[Sistem Cek Database Sertifikat]
    Query --> CalcDate[Hitung Jarak Tanggal Kadaluarsa: H-30, H-14, H-7, H-1]
    CalcDate --> Fetch{Apakah ada sertifikat yang kadaluarsa pada hari target?}
    
    Fetch -- Tidak Ada --> End[Selesai & Menunggu Hari Berikutnya]
    
    Fetch -- Ada --> Verify{Apakah periode warning ini sudah pernah terkirim sebelumnya?}
    Verify -- Sudah Pernah --> Skip[Lewati / Cegah Duplikasi Email]
    Skip --> End
    
    Verify -- Belum Pernah --> SendMail{Apakah Pegawai memiliki alamat Email?}
    
    SendMail -- Ya --> Send[Kirim Email Notifikasi Cantik ke Pegawai]
    Send --> LogSuccess[Simpan Log Notifikasi: Status 'Terkirim']
    
    SendMail -- Tidak --> LogFail[Simpan Log Notifikasi: Status 'Gagal' - Alamat email kosong]
    
    LogSuccess --> PushCheck{Apakah total email terkirim > 0?}
    LogFail --> End
    
    PushCheck -- Ya --> WebPush[Kirim Web Push Notification ke Semua Browser Admin]
    WebPush --> End
    PushCheck -- Tidak --> End
```

---

## 💻 5. Peta Lokasi File Kodingan (Code Files Mapping)

Berikut adalah daftar folder dan file penting yang berisi kodingan fitur-fitur di atas, agar Anda atau rekan Anda dapat langsung membacanya secara terstruktur:

### A. Konfigurasi Sistem & Environment
* **Variabel Koneksi Database & SMTP Email:**
  * File: [.env](file:///d:/sertfikat-digital/.env)
  * Keterangan: Berisi kredensial SMTP Gmail, port database, serta Public/Private Key VAPID untuk Push Notification.
* **Pengaturan Zona Waktu (Asia/Jakarta):**
  * File: [config/app.php](file:///d:/sertfikat-digital/config/app.php)
  * Keterangan: Mengatur zona waktu default agar *scheduler* tepat berbunyi jam 8 pagi WIB.

### B. Routing & Endpoint (Perutean Halaman)
* **Semua Rute Halaman & AJAX:**
  * File: [routes/web.php](file:///d:/sertfikat-digital/routes/web.php)
  * Keterangan: Mendaftarkan rute login, dashboard admin, rute CRUD Pegawai, Sertifikat, Log Notifikasi, dan subskripsi notifikasi browser.

### C. Logika Kontroler (Backend Logic)
* **Manajemen Dashboard & Akun:**
  * File: [app/Http/Controllers/AdminController.php](file:///d:/sertfikat-digital/app/Http/Controllers/AdminController.php)
  * Fungsi penting: `login` (autentikasi), `logout`, dan `dashboard` (mengisi data metric, chart kompetensi filter tahun, dan history log terbaru).
* **Manajemen Pegawai:**
  * File: [app/Http/Controllers/PenggunaController.php](file:///d:/sertfikat-digital/app/Http/Controllers/PenggunaController.php)
  * Fungsi penting: Operasi CRUD data pegawai PLN Batam lengkap beserta penanganan unggah gambar profil.
* **Manajemen Sertifikat:**
  * File: [app/Http/Controllers/SertifikatController.php](file:///d:/sertfikat-digital/app/Http/Controllers/SertifikatController.php)
  * Fungsi penting: Operasi CRUD sertifikat, multi-filter tabel dinamis, ekspor CSV (`exportCsv`), dan ekspor kustom ke format Excel (`exportExcel`).
* **Subskripsi Web Push:**
  * File: [app/Http/Controllers/PushController.php](file:///d:/sertfikat-digital/app/Http/Controllers/PushController.php)
  * Fungsi penting: `subscribe` (menyimpan data endpoint/browser admin ke database) dan `unsubscribe`.

### D. Model Database & Relasi (ORM Models)
* **Model Pegawai:** [app/Models/Pengguna.php](file:///d:/sertfikat-digital/app/Models/Pengguna.php)
* **Model Sertifikat:** [app/Models/Sertifikat.php](file:///d:/sertfikat-digital/app/Models/Sertifikat.php)
* **Model Log Notifikasi:** [app/Models/Notifikasi.php](file:///d:/sertfikat-digital/app/Models/Notifikasi.php)
* **Model Token Web Push:** [app/Models/PushSubscription.php](file:///d:/sertfikat-digital/app/Models/PushSubscription.php)
* **Model Admin Login:** [app/Models/Admin.php](file:///d:/sertfikat-digital/app/Models/Admin.php)

### E. Scheduler & Mesin Pengirim Email Otomatis
* **Pemicu Jadwal Harian (Jam 08:00 WIB):**
  * File: [routes/console.php](file:///d:/sertfikat-digital/routes/console.php) (Baris 12-13)
* **Logika Deteksi & Eksekusi Pengiriman Notifikasi:**
  * File: [app/Console/Commands/SendExpirationEmails.php](file:///d:/sertfikat-digital/app/Console/Commands/SendExpirationEmails.php)
  * Fungsi penting: `handle()` (query deteksi sisa H-30 s.d. H-1, kirim email ke pegawai, catat status sukses/gagal di database, dan panggil `sendPushNotifications`).
* **Struktur Mailable Laravel (Format Surat):**
  * File: [app/Mail/CertificateExpiration.php](file:///d:/sertfikat-digital/app/Mail/CertificateExpiration.php)
* **Desain Tampilan Email HTML (Email View):**
  * File: [resources/views/emails/certificate_expiration.blade.php](file:///d:/sertfikat-digital/resources/views/emails/certificate_expiration.blade.php)

### F. Antarmuka Pengguna (Frontend Views & PWA)
* **Kerangka Layout & Sistem Web Push Client:**
  * File: [resources/views/admin/layout.blade.php](file:///d:/sertfikat-digital/resources/views/admin/layout.blade.php)
  * Keterangan: Mengatur header, sidebar, footer, inisialisasi Service Worker (`sw.js`), meminta izin notifikasi browser, serta menghubungkan script ke endpoint `/push/subscribe`.
* **Halaman Dashboard Utama:** [resources/views/admin/dashboard.blade.php](file:///d:/sertfikat-digital/resources/views/admin/dashboard.blade.php)
* **Halaman Login Admin:** [resources/views/auth/login.blade.php](file:///d:/sertfikat-digital/resources/views/auth/login.blade.php)
* **Tampilan Export File Excel:** [resources/views/admin/sertifikat/excel.blade.php](file:///d:/sertfikat-digital/resources/views/admin/sertifikat/excel.blade.php)
* **PWA Service Worker:** [public/sw.js](file:///d:/sertfikat-digital/public/sw.js)
* **PWA Web Manifest:** [public/manifest.webmanifest](file:///d:/sertfikat-digital/public/manifest.webmanifest)

### G. Database Migrations & Seeding (Skema Awal)
* **Folder Migrasi Database:** [database/migrations/](file:///d:/sertfikat-digital/database/migrations/)
* **Default Seeder Admin Akun:** [database/seeders/AdminSeeder.php](file:///d:/sertfikat-digital/database/seeders/AdminSeeder.php)

---

## 🏃‍♂️ 6. Cara Menjalankan Sistem Operasional

Agar semua fitur di atas berfungsi penuh (terutama sistem otomatisasi email harian), komputer lokal/server harus menjalankan proses berikut:

### A. Tahap Inisialisasi Aplikasi (`setup.bat`)
Saat pertama kali aplikasi diletakkan di komputer baru, cukup jalankan file **`setup.bat`**. Script batch ini akan otomatis melakukan:
1. Download pustaka PHP via Composer (`composer install`).
2. Download pustaka tampilan via NPM (`npm install`).
3. Membuat salinan konfigurasi `.env` dari `.env.example`.
4. Membuat database key generator (`php artisan key:generate`).
5. Menghubungkan folder publik ke folder penyimpanan internal (`php artisan storage:link`).
6. Melakukan migrasi database dan mengisi data bawaan admin (`php artisan migrate --seed`).

### B. Tahap Operasional Harian (`run_server.bat`)
Saat admin ingin menggunakan aplikasi di komputer lokal sehari-hari, cukup klik ganda file **`run_server.bat`** (dan minimize terminalnya, jangan ditutup). File ini menjalankan dua server sekaligus di latar belakang:
1. **Web Server:** Berjalan pada port default Laravel (`http://127.0.0.1:8000`) agar admin dapat mengelola dashboard lewat browser.
2. **Scheduler Daemon (`schedule:work`):** Berjalan di latar belakang, bertindak sebagai pemicu (timer) yang melakukan pengecekan waktu setiap menit. Tepat pada pukul **08:00 WIB**, script ini akan menembakkan perintah `email:send-expiration` untuk memulai pengiriman notifikasi otomatis.

---
*Dokumentasi ini disusun secara profesional untuk mempermudah pemahaman arsitektur dan kegunaan aplikasi Monitoring Sertifikat Digital.*
