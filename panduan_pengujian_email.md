# 🧪 Panduan Praktis: Pengujian Sistem Email Notifikasi Otomatis
*Aplikasi Monitoring Sertifikat Digital - PLN Batam*

Panduan ini dibuat untuk memudahkan Admin atau Tim Pengembang dalam melakukan pengujian (*testing*) fitur pengiriman email notifikasi secara langsung tanpa harus menunggu jadwal otomatis jam 08:00 WIB pagi.

---

## 📋 1. Prasyarat Pengujian (Prerequisites)
Sebelum melakukan pengujian, pastikan kondisi berikut sudah terpenuhi:
1.  **Server Lokal Aktif:** Pastikan `run_server.bat` sedang berjalan.
2.  **Koneksi Internet:** Laptop/PC Anda terhubung ke internet (karena pengiriman email membutuhkan koneksi ke server SMTP Gmail).
3.  **Kredensial SMTP Valid:** Pengaturan email di file `.env` sudah benar. Aplikasi Anda saat ini terkonfigurasi menggunakan email pengirim: **`rudiyantozone@gmail.com`**.

---

## 🛠️ 2. Langkah-Langkah Pengujian Instan

Untuk melakukan pengetesan, ikuti 3 langkah mudah berikut:

### Langkah 1: Siapkan Data Uji di Aplikasi
Sistem hanya mengirim email jika ada sertifikat yang akan kadaluarsa tepat dalam **30, 14, 7, atau 1 hari lagi**. Kita akan membuat data tiruan (*dummy*) yang memenuhi kriteria ini:

1.  Buka web browser Anda, masuk ke aplikasi, dan login sebagai Admin.
2.  Pergi ke menu **Pegawai**, cari salah satu nama pegawai untuk diuji, lalu klik **Edit**.
3.  Ubah alamat email pegawai tersebut menjadi **alamat email pribadi Anda yang aktif** (tujuannya agar Anda bisa melihat email masuknya secara langsung). Klik **Simpan**.
4.  Pergi ke menu **Sertifikat**, pilih salah satu sertifikat yang dipegang oleh pegawai tersebut, lalu klik **Edit**.
5.  Ubah **Tanggal Berakhir** (`tgl_kadaluarsa`) sertifikat tersebut menjadi **tepat 30 hari lagi dari hari ini**.
    *   *Contoh:* Jika hari ini adalah **18 Mei 2026**, ubah tanggal berakhirnya menjadi **17 Juni 2026**.
6.  Klik **Simpan**.

---

### Langkah 2: Pemicuan Pengiriman Manual (Trigger Command)
Secara normal, sistem menunggu jam 8 pagi. Namun, kita dapat memaksa sistem memproses pengiriman sekarang juga melalui perintah terminal:

1.  Buka terminal baru / Command Prompt di folder proyek Anda (`d:\sertfikat-digital`).
2.  Jalankan perintah Artisan berikut:
    ```bash
    php artisan email:send-expiration
    ```

---

### Langkah 3: Verifikasi Hasil Pengujian
Setelah perintah di atas selesai dijalankan, lakukan tiga pengecekan berikut:

#### 1. Cek Output Terminal
Jika berhasil, terminal akan memunculkan log sukses pengiriman seperti ini:
```text
Email terkirim untuk [Nama Pegawai Anda] (30 Hari)
Selesai mengeksekusi Cron Job. Total email terkirim: 1
```

#### 2. Cek Kotak Masuk (Inbox) Email Anda
Buka inbox email pribadi Anda yang Anda masukkan di Langkah 1. Anda akan menerima email notifikasi resmi:
*   **Pengirim:** Sistem Sertifikat Manager
*   **Subjek:** *Peringatan 30 Hari: Masa Berlaku Sertifikat Hampir Habis*
*   **Isi:** Informasi detail mengenai nama pegawai, nomor sertifikat, nama sertifikasi, dan tombol ajukan perpanjangan dengan desain premium.

#### 3. Cek Dashboard & Log Notifikasi Aplikasi
*   Buka menu **Dashboard** pada aplikasi web Anda. Pada tabel **"Notifikasi Terbaru"** di bagian paling bawah, data notifikasi baru akan otomatis tercatat dengan status hijau **`Terkirim`**.
*   Anda juga dapat melihat riwayat lengkap pengujian ini pada menu **Notifikasi** di sidebar sebelah kiri.

---

## 🔍 3. Pemecahan Masalah (Troubleshooting) jika Email Tidak Masuk

Jika setelah menjalankan perintah di terminal Anda mendapatkan status **`Gagal`** atau email tidak kunjung masuk, berikut adalah hal yang perlu diperiksa:

| Gejala Masalah | Penyebab Umum | Solusi Perbaikan |
| :--- | :--- | :--- |
| **Pesan Gagal di Terminal: "Alamat email pegawai kosong"** | Email pegawai pada database bernilai null/kosong. | Pastikan email pegawai di menu Pegawai sudah diisi dengan benar. |
| **Pesan Gagal: "Connection could not be established..."** | PC Anda tidak terhubung ke internet atau port SMTP diblokir provider internet. | Pastikan koneksi internet Anda aktif dan tidak menggunakan VPN kantor yang memblokir port SMTP. |
| **Pesan Gagal: "Authentication failed..."** | Password SMTP Gmail (App Password) di file `.env` sudah kadaluarsa atau salah. | Buka file `.env` Anda, periksa bagian `MAIL_PASSWORD`. Pastikan kode sandi aplikasi Gmail 16-karakter tertulis dengan benar dan tanpa spasi. |
| **Status Terkirim di Terminal, tapi Inbox Kosong** | Email masuk ke folder lain. | Periksa folder **Spam** atau folder **Promotions/Update** pada akun Gmail Anda. |
