# E-Rapor Cerdas

Sistem penilaian siswa yang komprehensif untuk SD/SMP dengan pengelolaan multi-tahun ajaran, analisis data, dan rapor digital.

## 🚀 Fitur Utama

### Dashboard
- Ringkasan statistik (rata-rata, ketuntasan, total siswa)
- Grafik batang rata-rata per mata pelajaran
- Diagram lingkaran distribusi predikat
- Filter berdasarkan tahun ajaran dan kelas

### Master Data
- **Tahun Ajaran**: CRUD dengan status aktif/tidak aktif (hanya satu yang aktif)
- **Data Siswa**: Pendaftaran siswa dengan validasi duplikasi NIS + tahun ajaran

### Manajemen Nilai
- **Input Nilai**: Form input untuk 5 mata pelajaran dengan auto-kalkulasi rata-rata dan predikat
- **Daftar Nilai**: Tabel lengkap dengan filter, pencarian, dan indikator warna (merah = belum tuntas, hijau = tuntas)

### Pengaturan
- **KKM**: Pengaturan Kriteria Ketuntasan Minimal per mata pelajaran per tahun ajaran

### Kartu Siswa
- Rapor digital per siswa
- Perbandingan nilai siswa dengan rata-rata kelas
- Catatan guru yang dapat disimpan dan diedit

## 📋 Teknologi

- **Backend**: PHP 7.4+ dengan PDO
- **Database**: MySQL
- **Frontend**: HTML5, CSS3, JavaScript
- **UI Framework**: Bootstrap 5.3
- **Charts**: Chart.js 4.4
- **Icons**: Bootstrap Icons

## 🛠️ Instalasi

### 1. Clone/Extract Project
```bash
# Pastikan project berada di folder:
D:\laragon\www\E-Rapor-Cerdas
```

### 2. Import Database
1. Buka phpMyAdmin (http://localhost/phpmyadmin)
2. Buat database baru atau import file SQL
3. Import file `database/erapor_cerdas.sql`

### 3. Konfigurasi Database
Edit file `config/database.php` jika perlu:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // Sesuaikan dengan password MySQL Anda
define('DB_NAME', 'erapor_cerdas');
```

### 4. Akses Aplikasi
Buka browser dan akses:
```
http://localhost/E-Rapor-Cerdas
```

## 📊 Struktur Database

### Tabel `tahun_ajaran`
- id_tahun (PK)
- nama_tahun
- status (Aktif/Tidak Aktif)

### Tabel `siswa`
- id_siswa (PK)
- nis
- nama
- kelas
- jenis_kelamin
- id_tahun (FK)

### Tabel `kkm`
- id_kkm (PK)
- id_tahun (FK)
- ipa, ips, bahasa_indonesia, matematika, bahasa_inggris

### Tabel `nilai`
- id_nilai (PK)
- id_siswa (FK)
- ipa, ips, bahasa_indonesia, matematika, bahasa_inggris
- rata_rata (auto-calculated)
- predikat (auto-calculated: A/B/C/D)

### Tabel `catatan_siswa`
- id_catatan (PK)
- id_siswa (FK)
- isi_catatan

## 🎯 Cara Penggunaan

### 1. Setup Awal
1. **Tahun Ajaran**: Tambahkan tahun ajaran baru dan set salah satu sebagai "Aktif"
2. **KKM**: Atur KKM untuk tahun ajaran aktif
3. **Data Siswa**: Input data siswa untuk tahun ajaran aktif

### 2. Input Nilai
1. Pilih menu **Manajemen Nilai > Input Nilai**
2. Pilih tahun ajaran dan kelas
3. Pilih siswa dari daftar
4. Input nilai untuk 5 mata pelajaran
5. Sistem otomatis menghitung rata-rata dan predikat
6. Klik **Simpan Nilai**

### 3. Lihat Daftar Nilai
1. Pilih menu **Manajemen Nilai > Daftar Nilai**
2. Filter berdasarkan tahun ajaran, kelas, atau cari siswa
3. Lihat nilai dengan indikator warna
4. Klik tombol edit untuk mengubah nilai

### 4. Cetak Kartu Siswa
1. Pilih menu **Kartu Siswa**
2. Pilih tahun ajaran dan cari siswa
3. Lihat kartu rapor lengkap dengan grafik
4. Tambahkan catatan guru jika diperlukan

## 🎨 Predikat Penilaian

| Predikat | Rentang Nilai | Keterangan |
|----------|---------------|------------|
| A | 86 - 100 | Sangat Baik |
| B | 71 - 85 | Baik |
| C | 56 - 70 | Cukup |
| D | 0 - 55 | Kurang |

## 📝 Sample Data

Aplikasi sudah dilengkapi sample data untuk testing:
- 4 tahun ajaran (2023/2024 - 2024/2025)
- 10 siswa sample
- KKM default: 70 untuk semua mata pelajaran
- Sample nilai dan catatan

## 🔒 Keamanan

- Validasi input pada semua form
- Prepared statements untuk mencegah SQL Injection
- Sanitasi output untuk mencegah XSS
- CSRF protection (untuk implementasi lanjutan)

## 📱 Responsive Design

Aplikasi dirancang responsive dan dapat diakses dari:
- Desktop/Laptop
- Tablet
- Mobile phone

## 🐛 Troubleshooting

### Database connection failed
- Pastikan MySQL/MariaDB sudah berjalan
- Cek kredensial di `config/database.php`
- Pastikan database `erapor_cerdas` sudah dibuat

### Halaman blank/error
- Cek error log PHP
- Pastikan semua file ter-upload dengan benar
- Pastikan versi PHP minimal 7.4

### CSS/JS tidak load
- Cek BASE_URL di `config.php`
- Pastikan path assets benar

## 📄 License

Free to use for educational purposes.

## 👨‍💻 Developer

E-Rapor Cerdas v1.0
Dibuat untuk memudahkan guru dalam mengelola evaluasi pembelajaran.

---

**Version:** 1.0  
**Last Updated:** Februari 2026
