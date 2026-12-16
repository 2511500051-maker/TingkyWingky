NESTLY - Sistem Informasi Manajemen Kost
Aplikasi mobile Android berbasis Kotlin untuk mengelola data penghuni kost, informasi kamar, dan pencarian data secara *real-time* yang terintegrasi dengan RESTful API PHP dan database MySQL.

Pembagian Tugas Kelompok:

- Anggota 1: YOZALIA ILMANDRA 2511500067
  Tugas: Tema, ERD, schema.sql, endpoint utama, BASE_URL, dan demo koneksi.

- Anggota 2: M. KAESA DUDE 2511500066
  Tugas: Fitur GET (List, Search, Detail), Adapter, dan RecyclerView.

- Anggota 3: CHIKA ZAYYIN SALSABILLA 2511500044
  Tugas: Fitur POST (Form Tambah Data), validasi input, dan penanganan status 201/409/404.

- Anggota 4: CINTIA DIVANTI AGUSTIN 2511500051
  Tugas: Fitur PUT (Edit), DELETE (Hapus), auto-refresh, dokumentasi README, screenshot, dan kesimpulan.


Teknologi yang Digunakan:

- Aplikasi Mobile: Android Studio (Kotlin), Retrofit 2, Gson, RecyclerView
- Backend API: PHP 8 (REST API), MySQLi
- Database: MySQL (db_nestly)
- Server Lokal: Laragon


Screenshot Aplikasi

1. Halaman Utama (Daftar dan Pencarian Penghuni - Status 200 OK)
   ![Halaman Utama](IMG/halaman_utama.png)

2. Pencarian Data Tidak Ditemukan (Status 404 Not Found)
   ![Pencarian 404](IMG/pencarian_404.png)

3. Halaman Detail Penghuni (Mode Lihat Detail)
   ![Detail Penghuni](IMG/detail_penghuni.png)

4. Halaman Tambah Penghuni (Status 201 Created & 409 Conflict)
   ![Tambah Penghuni](IMG/tambah_penghuni.png)

5. Halaman Edit Data Penghuni (Status 200 OK)
   ![Edit Penghuni](IMG/edit_penghuni.png)

6. Konfirmasi Hapus Data Penghuni (Status 200 OK)
   ![Hapus Penghuni](IMG/hapus_penghuni.png)

Kesimpulan

Aplikasi manajemen penghuni kost Nestly berhasil dibangun menggunakan arsitektur client-server yang menghubungkan aplikasi Android (Kotlin, Retrofit2, dan RecyclerView) dengan layanan RESTful API berbasis PHP Native dan database MySQL (db_nestly) pada server lokal Laragon.

Seluruh operasi dasar pengelolaan data (CRUD: Create, Read, Update, Delete) serta fitur pencarian (Search) pada tabel penghuni yang berelasi dengan tabel kamar dapat berjalan secara real-time dan tersinkronisasi dengan baik antara antarmuka aplikasi dan basis data.

Implementasi penanganan kode status HTTP (200 OK untuk pengambilan/pembaruan/penghapusan data berhasil, 201 Created untuk penambahan data baru, 404 Not Found untuk data pencarian yang tidak ditemukan, dan 409 Conflict untuk pencegahan duplikasi kode penghuni) membuat komunikasi API lebih terstruktur, informatif, dan mencegah terjadinya kesalahan parsing JSON pada sisi klien Android.