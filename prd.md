Tentu, sebagai AI Education System Designer, Data Analyst, dan UI/UX Designer, saya akan merancang sistem penilaian siswa yang komprehensif dan terstruktur. Sistem ini akan diberi nama **"E-Rapor Cerdas"** , sebuah platform terpadu yang dirancang untuk memudahkan guru dalam mengelola evaluasi pembelajaran dari berbagai tahun ajaran dengan tampilan yang profesional, bersih, dan edukatif.

Berikut adalah rancangan lengkap sistem E-Rapor Cerdas:

---

# **Dokumen Rancangan Sistem: E-Rapor Cerdas**
**Versi:** 1.0
**Pengguna Target:** Guru SD/SMP
**Tujuan:** Mengelola nilai multi-tahun ajaran, memantau ketuntasan berbasis KKM, menganalisis data per kelas, memberikan umpan balik personal, dan menyusun rapor digital.

---

## **I. STRUKTUR NAVIGASI UTAMA (Sitemap)**

Sistem akan memiliki menu navigasi utama yang konsisten di bagian sidebar atau header atas:

1.  **Dashboard:** Ringkasan statistik dan grafik.
2.  **Master Data:**
    - Tahun Ajaran
    - Data Siswa
3.  **Manajemen Nilai:**
    - Input Nilai
    - Daftar Nilai Siswa
4.  **Pengaturan:**
    - KKM (Kriteria Ketuntasan Minimal)
5.  **Kartu Siswa:**
    - Lihat Kartu Nilai Per Siswa

---

## **II. DESKRIPSI MENU DAN FITUR**

### **1. Menu Pengelolaan Tahun Ajaran**
- **Fungsi:** Mengelola data tahun ajaran (contoh: 2023/2024 Ganjil, 2023/2024 Genap).
- **Tampilan:** Tabel daftar tahun ajaran dengan kolom: Nama Tahun Ajaran, Status (Aktif/Tidak Aktif), Aksi.
- **Fitur:**
    - **Tambah Data:** Form untuk memasukkan nama tahun ajaran baru.
    - **Edit Data:** Mengubah nama tahun ajaran yang sudah ada.
    - **Hapus Data:** Menghapus tahun ajaran (dengan konfirmasi, dan hanya bisa dihapus jika tidak memiliki data siswa terkait).
    - **Atur Status Aktif:** Tombol "Set Aktif" pada setiap baris data.
        - *Logika Sistem:* Hanya satu tahun ajaran yang boleh berstatus "Aktif". Ketika satu tahun diset aktif, tahun yang sebelumnya aktif otomatis berubah menjadi "Tidak Aktif".
        - *Dampak:* Tahun ajaran yang aktif ini akan menjadi *default* pada form input siswa dan input nilai.

### **2. Menu Input Data Siswa**
- **Fungsi:** Mendaftarkan siswa baru ke dalam sistem.
- **Form Input:**
    - **NIS (Nomor Induk Siswa):** `(Text field, wajib)`
    - **Nama Lengkap:** `(Text field, wajib)`
    - **Kelas:** `(Dropdown: 1A, 1B, 2A, ..., 6B untuk SD, atau 7A-9C untuk SMP)`
    - **Jenis Kelamin:** `(Radio button: Laki-laki / Perempuan)`
    - **Tahun Ajaran:** `(Dropdown, otomatis terisi data tahun ajaran. Nilai default adalah tahun ajaran yang berstatus "Aktif")`
    - **Tombol:** `[Simpan]` `[Reset]`
- **Fitur & Validasi:**
    - **Validasi Duplikasi:** Sistem akan memeriksa apakah kombinasi **NIS** dan **Tahun Ajaran** yang dipilih sudah ada di database.
        - Jika sudah ada, muncul pesan error: *"NIS sudah terdaftar untuk tahun ajaran ini."*
    - **Validasi Wajib:** Semua field harus diisi.
    - **Notifikasi:** Menggunakan *Toast Notification* (popup kecil) setelah berhasil menyimpan data.

### **3. Menu Input Nilai Siswa**
- **Fungsi:** Memasukkan nilai untuk 5 mata pelajaran per siswa.
- **Antarmuka:**
    - **Filter Pencarian:**
        - **Pilih Kelas:** `(Dropdown kelas)`
        - **Tahun Ajaran:** `(Dropdown, default adalah tahun ajaran aktif, namun bisa diubah)`
    - **Daftar Siswa:** Setelah memilih kelas dan tahun, akan muncul daftar siswa dalam bentuk kartu atau baris tabel sederhana. Guru memilih salah satu siswa untuk input nilai.
    - **Form Nilai Per Siswa:**
        - Menampilkan **Nama Siswa** dan **Kelas**.
        - Field input untuk 5 Mata Pelajaran:
            - IPA `(Number input)`
            - IPS `(Number input)`
            - Bahasa Indonesia `(Number input)`
            - Matematika `(Number input)`
            - Bahasa Inggris `(Number input)`
        - **Area Otomatis:**
            - **Rata-rata:** Terupdate otomatis setiap kali guru selesai mengetik nilai di salah satu field.
            - **Predikat:** Muncul otomatis berdasarkan rata-rata (A: 86–100, B: 71–85, C: 56–70, D: ≤55).
        - **Tombol:** `[Simpan Nilai]`
- **Fitur:**
    - **Notifikasi Toast:** Setelah menekan tombol simpan, muncul notifikasi di pojok layar: **"Nilai berhasil disimpan"** . Jika data sudah ada, sistem akan melakukan *update* (bukan buat data baru) dan menampilkan notifikasi **"Nilai berhasil diperbarui"** .

### **4. Menu Pengaturan KKM (Kriteria Ketuntasan Minimal)**
- **Fungsi:** Menentukan nilai minimal untuk setiap mata pelajaran yang berlaku pada satu tahun ajaran tertentu.
- **Antarmuka:**
    - **Pilih Tahun Ajaran:** `(Dropdown)`
    - **Tabel KKM per Mata Pelajaran:**
        | Mata Pelajaran | KKM | Status (Contoh Otomatis) |
        | :--- | :--- | :--- |
        | IPA | `(Input Number)` | - |
        | IPS | `(Input Number)` | - |
        | Bahasa Indonesia | `(Input Number)` | - |
        | Matematika | `(Input Number)` | - |
        | Bahasa Inggris | `(Input Number)` | - |
    - **Tombol:** `[Simpan Pengaturan KKM]`
- **Logika Sistem:** Data KKM ini akan menjadi patokan di menu Daftar Nilai untuk menentukan status "Tuntas" atau "Tidak Tuntas" per mata pelajaran.

### **5. Menu Daftar Nilai Siswa (Tabel Utama)**
- **Fungsi:** Melihat, menyaring, dan mengedit semua nilai siswa.
- **Fitur Filter & Pencarian (di atas tabel):**
    - **Filter Kelas:** `(Dropdown)`
    - **Filter Tahun Ajaran:** `(Dropdown)`
    - **Pencarian:** `(Search bar untuk mencari berdasarkan NIS atau Nama Siswa)`
    - **Tombol Filter:** `[Terapkan Filter]`
- **Tampilan Tabel:**
    - Kolom: No, NIS, Nama, Kelas, Tahun Ajaran, Nilai IPA, Nilai IPS, Nilai B. Indo, Nilai Matematika, Nilai B. Inggris, Rata-rata, Predikat, Aksi.
    - **Indikator Warna pada Nilai:**
        - Jika nilai < KKM mata pelajaran tersebut, teks nilai akan berwarna **Merah**.
        - Jika nilai >= KKM, teks nilai berwarna **Hijau**.
    - **Penyortiran Otomatis:** Tabel dapat diatur untuk secara otomatis menyortir/menampilkan siswa dengan nilai di bawah KKM di bagian atas (misalnya dengan mengklik tombol "Urutkan berdasarkan status belum tuntas").
    - **Opsi Edit:** Pada kolom Aksi, terdapat tombol `Edit` yang akan membuka form (mirip dengan menu Input Nilai) untuk mengubah nilai siswa tersebut.

### **6. Dashboard Guru**
- **Fungsi:** Menyajikan analisis data dan statistik secara visual.
- **Filter Dashboard:**
    - **Pilih Kelas:** `(Dropdown)`
    - **Pilih Tahun Ajaran:** `(Dropdown)`
- **Komponen Statistik (Card):**
    1.  **Rata-rata Kelas:** Menampilkan angka rata-rata nilai gabungan untuk kelas dan tahun yang dipilih.
    2.  **Jumlah Siswa:** Total siswa dalam filter.
    3.  **Ketuntasan:** Menampilkan ringkasan "Tuntas: X siswa" dan "Tidak Tuntas: Y siswa".
- **Grafik Visual:**
    1.  **Grafik Batang (Rata-rata per Mata Pelajaran):** Menampilkan perbandingan rata-rata nilai IPA, IPS, B. Indo, Matematika, B. Inggris.
    2.  **Diagram Lingkaran (Distribusi Predikat):** Menampilkan proporsi siswa yang mendapat predikat A, B, C, dan D.
    3.  **Grafik Garis (Opsional):** Perbandingan rata-rata nilai antar kelas di tahun yang sama.

### **7. Menu Kartu Nilai Per Siswa (Rapor Digital)**
- **Fungsi:** Melihat detail nilai seorang siswa secara personal, lengkap dengan catatan guru.
- **Antarmuka:**
    - **Pemilihan Siswa:**
        - **Dropdown:** Daftar semua siswa aktif (NIS - Nama).
        - **Pencarian:** Kotak pencarian untuk mengetik nama/NIS.
    - **Setelah siswa dipilih, tampilkan "Kartu Rapor" dengan desain bersih:**
        - **Header:** NIS, Nama, Kelas, Tahun Ajaran, Foto Profil (Placeholder).
        - **Tabel Nilai:**
            | Mata Pelajaran | Nilai | KKM | Status |
            | :--- | :--- | :--- | :--- |
            | IPA | 85 | 70 | Tuntas (Hijau) |
            | IPS | 60 | 70 | Tidak Tuntas (Merah) |
            | ... | ... | ... | ... |
        - **Ringkasan Akhir:**
            - **Rata-rata:** ... (Angka)
            - **Predikat:** ... (A/B/C/D)
        - **Grafik Mini:** Diagram batang kecil yang menunjukkan perbandingan nilai siswa dengan rata-rata kelas (jika memungkinkan).
        - **Area Catatan Guru:**
            - `(Textarea)`
            - *Placeholder:* "Tulis catatan untuk siswa ini, misalnya: Tingkatkan lagi hafalan perkaliannya..."
            - **Tombol:** `[Simpan Catatan]`
            - *Fitur:* Catatan ini tersimpan per siswa per tahun ajaran dan bisa diedit kapan saja.

---

## **III. ALUR DATA DAN STRUKTUR PENYIMPANAN**

Data akan disimpan dalam format tabel (seperti Google Sheets atau CSV). Berikut skema relasinya:

1.  **Tabel `tahun_ajaran`**
    - `id_tahun` (Primary Key / ID Unik)
    - `nama_tahun` (Contoh: 2024/2025 Ganjil)
    - `status` (Aktif / Tidak Aktif)

2.  **Tabel `siswa`**
    - `id_siswa` (Primary Key / ID Unik)
    - `nis` (Nomor Induk Siswa)
    - `nama`
    - `kelas`
    - `jenis_kelamin`
    - `id_tahun` (Foreign Key, menghubungkan ke tabel tahun_ajaran)
    - *(Unik: Kombinasi `nis` + `id_tahun` tidak boleh duplikat)*

3.  **Tabel `kkm`**
    - `id_kkm` (Primary Key)
    - `id_tahun` (Foreign Key)
    - `ipa`
    - `ips`
    - `bahasa_indonesia`
    - `matematika`
    - `bahasa_inggris`

4.  **Tabel `nilai`**
    - `id_nilai` (Primary Key)
    - `id_siswa` (Foreign Key, menghubungkan ke tabel siswa)
    - `ipa`
    - `ips`
    - `bahasa_indonesia`
    - `matematika`
    - `bahasa_inggris`
    - `rata_rata` (Dihitung otomatis oleh sistem)
    - `predikat` (Dihitung otomatis oleh sistem)

5.  **Tabel `catatan_siswa`**
    - `id_catatan` (Primary Key)
    - `id_siswa` (Foreign Key)
    - `isi_catatan` (Text)
    - `tanggal_diperbarui`

---

## **IV. DESAIN UI/UX: KESAN PROFESIONAL DAN EDUKATIF**

- **Skema Warna:** Dominasi warna biru (melambangkan kepercayaan dan profesionalisme) dipadukan dengan putih untuk kebersihan. Warna aksen hijau untuk "Tuntas" dan merah untuk "Tidak Tuntas" atau peringatan.
- **Tipografi:** Menggunakan font sans-serif modern (seperti Inter, Poppins, atau Roboto) yang mudah dibaca di layar.
- **Tata Letak:**
    - **Konsisten:** Setiap halaman memiliki struktur yang sama.
    - **Bersih:** Banyak ruang kosong (*white space*) agar tidak terlihat penuh.
    - **Fokus:** Tombol aksi utama (seperti Simpan) diberi warna yang menonjol.
- **Interaksi:**
    - *Hover effect* pada tombol dan baris tabel.
    - *Smooth transition* saat membuka menu.
    - **Notifikasi Toast:** Muncul di pojok kanan atas, tidak mengganggu, dan menghilang otomatis setelah 3 detik.
    - *Loading spinner* saat memproses data.

---

## **V. KESIMPULAN**

Rancangan **E-Rapor Cerdas** ini adalah solusi terpadu yang menjawab semua kebutuhan guru dalam mengelola penilaian multi-tahun ajaran. Dengan struktur menu yang jelas, fitur validasi data yang kuat, visualisasi data pada dashboard, dan sentuhan personal melalui kartu siswa dan catatan guru, sistem ini siap dikembangkan menjadi aplikasi web atau sekolah yang fungsional dan mudah digunakan. Fokus pada keteraturan data dan desain yang ramah guru menjadi kunci utama dari rancangan ini.