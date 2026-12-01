# Dokumentasi Proyek Basis Data Fase 4: Aplikasi Web BEM KM IPB

**Mata Kuliah:** Basis Data  
**Program Studi:** Ilmu Komputer - IPB University  
**Kelompok:** 5 (Paralel P1)  
**Anggota:**  
1. Naura Dwi Khalisya (M0403251008)  
2. Muhammad Irham Firdana (M0403251054)  
3. Zeindra Raja Andevandtra (M0403251128)  

---

### 1. Nama Proses Bisnis Utama
**"Manajemen Kegiatan dan Program Kerja BEM KM IPB University"**

Sistem ini mengelola siklus perencanaan dan pelaksanaan kegiatan di bawah naungan Program Kerja setiap Departemen, mencakup pengajuan estimasi anggaran proposal hingga pelaporan realisasi (LPJ), serta pengelolaan struktur penugasan pengurus BEM.

---

### 2. Fitur CRUD yang Diimplementasikan

#### A. Modul Kegiatan (Proses Bisnis Utama)
- **Create (`/kegiatan/create.php`):** Form tambah kegiatan baru berdasarkan program kerja, tanggal mulai/selesai, lokasi, status, serta opsi pengajuan proposal anggaran awal.
- **Read (`/kegiatan/index.php` & `/kegiatan/detail.php`):** Tabel daftar kegiatan dengan pencarian dan filter departemen, serta halaman rincian lengkap kegiatan, proposal, dan realisasi anggaran LPJ.
- **Update (`/kegiatan/edit.php`):** Form edit data kegiatan, jadwal, status pelaksanaan, approval status proposal, dan penginputan data laporan LPJ.
- **Delete (`/kegiatan/delete.php`):** Hapus data kegiatan dengan konfirmasi popup JavaScript.

#### B. Modul Pengurus BEM (SDM & Organisasi)
- **Create (`/pengurus/create.php`):** Form penugasan mahasiswa ke departemen dan jabatan fungsionaris BEM.
- **Read (`/pengurus/index.php`):** Daftar struktur pengurus dengan filter departemen dan jabatan.
- **Update (`/pengurus/edit.php`):** Update jabatan, periode, dan status keaktifan pengurus.
- **Delete (`/pengurus/delete.php`):** Hapus penugasan pengurus dengan konfirmasi popup.

#### C. Dashboard Utama (`index.php`)
- Menampilkan ringkasan data pengurus, proker, dan kegiatan.
- Menampilkan laporan ketercapaian proker dan serapan anggaran sesuai **SQL Mission Objective #8**.

---

### 3. Cara Menjalankan Aplikasi

1. **Persiapan Database:**
   - Buat database baru bernama `bemkmipb` di PostgreSQL.
   - Buka terminal / query tool (pgAdmin atau DBeaver), lalu import file `database.sql`:
     ```bash
     psql -h localhost -p 2427 -U postgres -d bemkmipb -f database.sql
     ```

2. **Konfigurasi Koneksi:**
   - Cek file `config/db.php`, sesuaikan kredensial jika berbeda:
     ```php
     $host = 'localhost';
     $port = '2427';
     $dbname = 'bemkmipb';
     $user = 'postgres/user kalian';
     $password = 'password kalian';
     ```

3. **Menjalankan Web Server:**
   - Masuk ke folder proyek via terminal, lalu jalankan perintah bawaan PHP:
     ```bash
     php -S localhost:8000
     ```
   - Buka browser dan akses alamat:
     ```
     http://localhost:8000
     ```

---

### 4. Struktur Folder Proyek
```text
CobaBasdat/
├── config/
│   ├── db.php            # Koneksi database PostgreSQL
│   └── time.php          # Konfigurasi zona waktu & helper format
├── layout/
│   ├── header.php        # Header HTML, CSS & navigasi
│   ├── navbar.php        # Menu navigasi sidebar samping (desktop & mobile)
│   └── footer.php        # Footer & konfirmasi hapus
├── kegiatan/             # Modul CRUD Kegiatan
│   ├── index.php         # Daftar kegiatan
│   ├── create.php        # Form tambah
│   ├── edit.php          # Form edit
│   ├── detail.php        # Rincian kegiatan
│   └── delete.php        # Proses hapus
├── pengurus/             # Modul CRUD Pengurus
│   ├── index.php         # Daftar pengurus
│   ├── create.php        # Form tambah
│   ├── edit.php          # Form edit
│   └── delete.php        # Proses hapus
├── index.php             # Halaman utama / dashboard
├── database.sql          # File ekspor basis data
└── README.md             # Dokumentasi proyek
```
