-- Hapus tabel lama jika sudah ada
DROP TABLE IF EXISTS peserta CASCADE;
DROP TABLE IF EXISTS panitia CASCADE;
DROP TABLE IF EXISTS laporan CASCADE;
DROP TABLE IF EXISTS proposal CASCADE;
DROP TABLE IF EXISTS kegiatan CASCADE;
DROP TABLE IF EXISTS program_kerja CASCADE;
DROP TABLE IF EXISTS pengurus CASCADE;
DROP TABLE IF EXISTS jabatan CASCADE;
DROP TABLE IF EXISTS departemen CASCADE;
DROP TABLE IF EXISTS periode CASCADE;
DROP TABLE IF EXISTS mahasiswa CASCADE;

-- 1. Tabel Mahasiswa
CREATE TABLE mahasiswa (
    nim CHAR(11) PRIMARY KEY,
    nama_mahasiswa VARCHAR(100) NOT NULL,
    jenis_kelamin VARCHAR(20) NOT NULL CHECK (jenis_kelamin IN ('Laki-laki', 'Perempuan')),
    angkatan INT NOT NULL,
    program_studi VARCHAR(50) NOT NULL,
    fakultas VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    no_telepon VARCHAR(20)
);

-- 2. Tabel Periode
CREATE TABLE periode (
    id_periode VARCHAR(10) PRIMARY KEY,
    tahun_mulai INT NOT NULL,
    tahun_selesai INT NOT NULL,
    status_periode VARCHAR(20) NOT NULL CHECK (status_periode IN ('Aktif', 'Tidak Aktif')),
    CHECK (tahun_selesai >= tahun_mulai)
);

-- 3. Tabel Departemen
CREATE TABLE departemen (
    id_departemen VARCHAR(10) PRIMARY KEY,
    nama_departemen VARCHAR(100) NOT NULL,
    deskripsi TEXT
);

-- 4. Tabel Jabatan
CREATE TABLE jabatan (
    id_jabatan VARCHAR(10) PRIMARY KEY,
    nama_jabatan VARCHAR(50) NOT NULL,
    tingkatan VARCHAR(30) NOT NULL
);

-- 5. Tabel Pengurus
CREATE TABLE pengurus (
    id_pengurus VARCHAR(15) PRIMARY KEY,
    nim CHAR(11) NOT NULL,
    id_periode VARCHAR(10) NOT NULL,
    id_departemen VARCHAR(10) NOT NULL,
    id_jabatan VARCHAR(10) NOT NULL,
    tanggal_mulai DATE NOT NULL,
    tanggal_selesai DATE,
    status_pengurus VARCHAR(20) NOT NULL CHECK (status_pengurus IN ('Aktif', 'Tidak Aktif', 'Demisioner')),
    FOREIGN KEY (nim) REFERENCES mahasiswa(nim) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (id_periode) REFERENCES periode(id_periode) ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (id_departemen) REFERENCES departemen(id_departemen) ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (id_jabatan) REFERENCES jabatan(id_jabatan) ON DELETE RESTRICT ON UPDATE CASCADE
);

-- 6. Tabel Program Kerja
CREATE TABLE program_kerja (
    id_proker VARCHAR(15) PRIMARY KEY,
    id_departemen VARCHAR(10) NOT NULL,
    id_periode VARCHAR(10) NOT NULL,
    nama_proker VARCHAR(150) NOT NULL,
    deskripsi TEXT,
    target TEXT,
    status_proker VARCHAR(30) NOT NULL CHECK (status_proker IN ('Direncanakan', 'Berjalan', 'Selesai', 'Tertunda')),
    FOREIGN KEY (id_departemen) REFERENCES departemen(id_departemen) ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (id_periode) REFERENCES periode(id_periode) ON DELETE RESTRICT ON UPDATE CASCADE
);

-- 7. Tabel Kegiatan
CREATE TABLE kegiatan (
    id_kegiatan VARCHAR(15) PRIMARY KEY,
    id_proker VARCHAR(15) NOT NULL,
    nama_kegiatan VARCHAR(150) NOT NULL,
    tanggal_mulai DATE NOT NULL,
    tanggal_selesai DATE NOT NULL,
    lokasi VARCHAR(100),
    deskripsi TEXT,
    status_kegiatan VARCHAR(30) NOT NULL CHECK (status_kegiatan IN ('Direncanakan', 'Berlangsung', 'Selesai', 'Dibatalkan')),
    CHECK (tanggal_selesai >= tanggal_mulai),
    FOREIGN KEY (id_proker) REFERENCES program_kerja(id_proker) ON DELETE CASCADE ON UPDATE CASCADE
);

-- 8. Tabel Proposal
CREATE TABLE proposal (
    id_proposal VARCHAR(15) PRIMARY KEY,
    id_kegiatan VARCHAR(15) NOT NULL UNIQUE,
    tanggal_pengajuan DATE NOT NULL,
    tanggal_persetujuan DATE,
    status_proposal VARCHAR(30) NOT NULL CHECK (status_proposal IN ('Diajukan', 'Direvisi', 'Disetujui', 'Ditolak')),
    anggaran NUMERIC(12,2) NOT NULL CHECK (anggaran >= 0),
    catatan TEXT,
    FOREIGN KEY (id_kegiatan) REFERENCES kegiatan(id_kegiatan) ON DELETE CASCADE ON UPDATE CASCADE
);

-- 9. Tabel Laporan (LPJ)
CREATE TABLE laporan (
    id_laporan VARCHAR(15) PRIMARY KEY,
    id_kegiatan VARCHAR(15) NOT NULL UNIQUE,
    tanggal_laporan DATE NOT NULL,
    ringkasan TEXT,
    realisasi_anggaran NUMERIC(12,2) NOT NULL CHECK (realisasi_anggaran >= 0),
    hasil_kegiatan TEXT,
    evaluasi TEXT,
    FOREIGN KEY (id_kegiatan) REFERENCES kegiatan(id_kegiatan) ON DELETE CASCADE ON UPDATE CASCADE
);

-- 10. Tabel Panitia
CREATE TABLE panitia (
    id_panitia VARCHAR(15) PRIMARY KEY,
    id_pengurus VARCHAR(15) NOT NULL,
    id_kegiatan VARCHAR(15) NOT NULL,
    peran VARCHAR(50) NOT NULL,
    FOREIGN KEY (id_pengurus) REFERENCES pengurus(id_pengurus) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (id_kegiatan) REFERENCES kegiatan(id_kegiatan) ON DELETE CASCADE ON UPDATE CASCADE
);

-- 11. Tabel Peserta
CREATE TABLE peserta (
    id_peserta VARCHAR(15) PRIMARY KEY,
    nim CHAR(11) NOT NULL,
    id_kegiatan VARCHAR(15) NOT NULL,
    tanggal_daftar DATE NOT NULL,
    status_kehadiran VARCHAR(30) NOT NULL CHECK (status_kehadiran IN ('Hadir', 'Tidak Hadir', 'Terdaftar')),
    FOREIGN KEY (nim) REFERENCES mahasiswa(nim) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (id_kegiatan) REFERENCES kegiatan(id_kegiatan) ON DELETE CASCADE ON UPDATE CASCADE
);

-- =========================================================
-- PENGISIAN DATA AWAL (DML)
-- =========================================================

-- Data Mahasiswa
INSERT INTO mahasiswa (nim, nama_mahasiswa, jenis_kelamin, angkatan, program_studi, fakultas, email, no_telepon) VALUES
('M0403251008', 'Naura Dwi Khalisya', 'Perempuan', 62, 'Ilmu Komputer', 'SSMI', 'naura@apps.ipb.ac.id', '081234567890'),
('M0403251054', 'Muhammad Irham Firdana', 'Laki-laki', 62, 'Ilmu Komputer', 'SSMI', 'irham@apps.ipb.ac.id', '081234567891'),
('M0403251128', 'Zeindra Raja Andevandtra', 'Laki-laki', 62, 'Ilmu Komputer', 'SSMI', 'zeindra@apps.ipb.ac.id', '081234567892');

-- Data Periode
INSERT INTO periode (id_periode, tahun_mulai, tahun_selesai, status_periode) VALUES
('P2025', 2025, 2026, 'Tidak Aktif'),
('P2026', 2026, 2027, 'Aktif');

-- Data Departemen
INSERT INTO departemen (id_departemen, nama_departemen, deskripsi) VALUES
('DAP', 'Departemen Akademik dan Prestasi', 'Pusat pengembangan prestasi akademik mahasiswa.'),
('DSB', 'Departemen Seni dan Budaya', 'Wadah kreativitas dan apresiasi seni budaya.'),
('BIRO01', 'Biro Sekretariat dan Keuangan', 'Pengelolaan administrasi kesekretariatan dan keuangan internal.');

-- Data Jabatan
INSERT INTO jabatan (id_jabatan, nama_jabatan, tingkatan) VALUES
('JAB01', 'Kepala Departemen / Kepala Biro', 'BPH Inti'),
('JAB02', 'Sekretaris / Bendahara Departemen', 'BPH Pendukung'),
('JAB03', 'Staf Ahli / Staf', 'Staf Pengurus');

-- Data Pengurus
INSERT INTO pengurus (id_pengurus, nim, id_periode, id_departemen, id_jabatan, tanggal_mulai, tanggal_selesai, status_pengurus) VALUES
('PENG01', 'M0403251008', 'P2026', 'DAP', 'JAB01', '2026-01-15', '2027-01-15', 'Aktif'),
('PENG02', 'M0403251054', 'P2026', 'DSB', 'JAB02', '2026-01-15', '2027-01-15', 'Aktif'),
('PENG03', 'M0403251128', 'P2026', 'BIRO01', 'JAB01', '2026-01-15', '2027-01-15', 'Aktif');

-- Data Program Kerja
INSERT INTO program_kerja (id_proker, id_departemen, id_periode, nama_proker, deskripsi, target, status_proker) VALUES
('PRK01', 'DAP', 'P2026', 'Pekan Apresiasi Prestasi', 'Ajang penghargaan bagi mahasiswa berprestasi.', '100 Mahasiswa', 'Berjalan'),
('PRK02', 'DSB', 'P2026', 'Festival Budaya Nusantara', 'Pagelaran seni dan budaya tradisional.', '500 Peserta', 'Direncanakan');

-- Data Kegiatan
INSERT INTO kegiatan (id_kegiatan, id_proker, nama_kegiatan, tanggal_mulai, tanggal_selesai, lokasi, deskripsi, status_kegiatan) VALUES
('KEG01', 'PRK01', 'Awarding Night PAPRESI 2026', '2026-05-10', '2026-05-10', 'Auditorium Andi Hakim Nasoetion', 'Malam puncak penganugerahan.', 'Direncanakan'),
('KEG02', 'PRK02', 'Gelar Seni Nusantara', '2026-08-20', '2026-08-21', 'Gymnasium IPB', 'Pameran dan pentas seni.', 'Direncanakan');

-- Data Proposal
INSERT INTO proposal (id_proposal, id_kegiatan, tanggal_pengajuan, tanggal_persetujuan, status_proposal, anggaran, catatan) VALUES
('PROP01', 'KEG01', '2026-03-10', '2026-03-20', 'Disetujui', 5000000.00, 'Proposal disetujui dengan catatan revisi.'),
('PROP02', 'KEG02', '2026-04-05', NULL, 'Diajukan', 12500000.00, 'Menunggu review dari pihak kemahasiswaan.');

-- Data Laporan LPJ
INSERT INTO laporan (id_laporan, id_kegiatan, tanggal_laporan, ringkasan, realisasi_anggaran, hasil_kegiatan, evaluasi) VALUES
('LAP01', 'KEG01', '2026-05-15', 'Kegiatan berjalan lancar dihadiri 120 orang.', 4800000.00, 'Sukses dan melampaui target peserta.', 'Perlu peningkatan koordinasi logistik.');

-- Data Panitia & Peserta
INSERT INTO panitia (id_panitia, id_pengurus, id_kegiatan, peran) VALUES
('PAN01', 'PENG01', 'KEG01', 'Ketua Pelaksana'),
('PAN02', 'PENG02', 'KEG02', 'Koordinator Acara');

INSERT INTO peserta (id_peserta, nim, id_kegiatan, tanggal_daftar, status_kehadiran) VALUES
('PST01', 'M0403251128', 'KEG01', '2026-05-01', 'Hadir');
