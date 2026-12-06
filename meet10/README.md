# SPESIFIKASI PROYEK & PRD
## Website PPDB SMAN Banua Kalsel

---

### 1. Identitas & Deskripsi Proyek
| Item | Detail |
| :--- | :--- |
| **Nama Proyek** | Website PPDB SMAN Banua Kalsel |
| **Jenis Proyek** | Aplikasi Web Dinamis (Front End dan Back End) |
| **Target Pengguna** | Calon siswa, orang tua, dan panitia PPDB |
| **Platform** | Web Responsive |

#### Deskripsi
Website PPDB SMAN Banua Kalsel merupakan aplikasi web Penerimaan Peserta Didik Baru (PPDB) yang menggabungkan antarmuka Front End yang informatif dan mudah digunakan dengan sistem Back End dan database MySQL. Website ini memfasilitasi penyampaian informasi pendaftaran, pengisian formulir calon siswa secara daring, serta pengelolaan data pendaftar dan status seleksi secara terstruktur.

---

### 2. Tujuan
- Menyediakan informasi resmi PPDB SMAN Banua Kalsel (persyaratan umum, pilihan jurusan IPA dan IPS, kuota, serta statistik pendaftar).
- Menyediakan formulir pendaftaran daring bagi calon siswa yang langsung tersimpan ke database.
- Memudahkan panitia PPDB dalam memantau, memperbarui data/status seleksi, dan mengelola data pendaftar.
- Menyusun rancangan pengembangan bertahap dari sistem inti hingga autentikasi pengguna dan integrasi API eksternal.

---

### 3. Fitur Utama
#### Sisi Front End
- **Beranda Informasi PPDB:** Hero banner sekolah, persyaratan pendaftaran, ringkasan kuota jurusan (IPA/IPS), jumlah pendaftar terkini, serta notifikasi status pendaftaran.
- **Formulir Pendaftaran PPDB:** Input biodata calon siswa (NISN, nama lengkap, jenis kelamin, asal sekolah, pilihan jurusan, nilai rata-rata rapor, dan alamat).
- **Halaman Data Pendaftar:** Tabel daftar calon siswa yang dilengkapi badge status seleksi (`Menunggu`, `Diterima`, `Tidak Diterima`) serta tombol aksi.
- **Formulir Edit Data:** Halaman pembaruan biodata dan status seleksi calon siswa.

#### Sisi Back End
- **Koneksi Database (`config.php`):** Menghubungkan aplikasi PHP ke database MySQL `ppdb_banua`.
- **Proses Pendaftaran (`proses-pendaftaran.php`):** Validasi data wajib, pengecekan keunikan NISN, dan penyimpanan data pendaftar baru ke tabel `pendaftar_ppdb`.
- **Pengelolaan Data (`list-siswa.php`, `proses-edit.php`, `hapus.php`):** Pengambilan rekap dan daftar pendaftar dari database, pembaruan biodata/status seleksi, serta penghapusan data dengan konfirmasi.

---

### 4. Ruang Lingkup Proyek
* **Pengelolaan Data**
  * Operasi CRUD (Create, Read, Update, Delete) untuk data calon siswa pada database MySQL (`ppdb_banua`, tabel `pendaftar_ppdb`).
  * Penyimpanan biodata pendaftar, nilai rata-rata rapor, pilihan jurusan, serta status seleksi secara persisten.
* **Logika Bisnis**
  * Penetapan aturan pendaftaran: setiap calon siswa hanya boleh terdaftar satu kali berdasarkan keunikan `nisn`.
  * Validasi rentang nilai rata-rata rapor (0–100) dengan acuan syarat PPDB minimal 80 dan pilihan jurusan (`IPA` atau `IPS`).
  * Pengaturan alur status seleksi otomatis dimulai dari `Menunggu` saat mendaftar, lalu dapat diverifikasi panitia menjadi `Diterima` atau `Tidak Diterima`.
  * Perhitungan jumlah pendaftar masuk per jurusan pada halaman beranda.
* **Authentifikasi dan Security**
  * Validasi seluruh input wajib dan tipe data pada sisi server (PHP) maupun form HTML.
  * Sanitasi query database dan output HTML untuk mencegah kesalahan query serta injeksi skrip (XSS).
  * Konfirmasi sebelum penghapusan data pendaftar.
  * Pembagian hak akses pengguna antara pengunjung/calon siswa (pendaftaran & informasi) dan panitia/admin (login admin untuk pengelolaan, verifikasi status, dan penghapusan data pada tahap pengembangan lanjutan).
* **API (Application Programming Interface)**
  * Rancangan integrasi **Payment Gateway** (seperti Midtrans atau Xendit) untuk pembayaran biaya formulir/pendaftaran PPDB secara daring dan pembaruan status pembayaran otomatis melalui webhook/callback API.
  * Peluang integrasi API verifikasi data sekolah/NISN eksternal bila diperlukan pada pengembangan berikutnya.

---

### 5. Rencana Implementasi (Front End & Back End)
#### Tahap 1 — Implementasi Inti (Sudah Berjalan)
* **Front End:**
  * Penyusunan antarmuka responsif menggunakan HTML5 semantik dan CSS3 (`style.css`) untuk halaman beranda, form pendaftaran, daftar pendaftar, dan form edit.
* **Back End & Database:**
  * Pembuatan skema database MySQL `ppdb_banua` dan tabel `pendaftar_ppdb` (`database.sql`).
  * Implementasi koneksi PHP (`mysqli`) dan seluruh alur CRUD (pendaftaran, tampil data, rekap jurusan, edit status seleksi, dan hapus data).

#### Tahap 2 — Pengembangan Lanjutan
* **Authentifikasi Admin:** Penambahan halaman login dan session PHP agar fitur ubah status seleksi dan hapus data hanya bisa diakses oleh panitia PPDB.
* **Integrasi API Payment Gateway:** Penambahan tabel transaksi pembayaran dan integrasi API Payment Gateway untuk konfirmasi pembayaran pendaftaran secara otomatis.

---

### 6. Struktur Database
* **Database:** `ppdb_banua`
* **Tabel:** `pendaftar_ppdb`
  * `id` (`INT AUTO_INCREMENT`, Primary Key)
  * `nisn` (`VARCHAR(20)`, Unique)
  * `nama` (`VARCHAR(100)`)
  * `jenis_kelamin` (`VARCHAR(20)`)
  * `sekolah_asal` (`VARCHAR(100)`)
  * `jurusan` (`VARCHAR(20)`)
  * `nilai_rata` (`DECIMAL(5,2)`)
  * `alamat` (`VARCHAR(255)`)
  * `status_seleksi` (`VARCHAR(20)`)

---

### 7. User Flow & Struktur Project
**Alur Calon Siswa:**  
Beranda → Informasi & Persyaratan PPDB → Daftar Sekarang → Isi Formulir → Simpan ke Database → Data Pendaftar

**Alur Panitia PPDB:**  
Data Pendaftar → Edit Data / Ubah Status Seleksi → Simpan Perubahan  
Data Pendaftar → Hapus Data → Konfirmasi → Data Terhapus

```text
meet10/
├── index.php
├── form-daftar.php
├── proses-pendaftaran.php
├── list-siswa.php
├── form-edit.php
├── proses-edit.php
├── hapus.php
├── config.php
├── database.sql
├── style.css
├── README.md
└── assets/
    ├── banua.png
    └── school.jpg
```

---

### 8. Acceptance Criteria
* Seluruh menu navigasi (`Beranda`, `Daftar PPDB`, `Data Pendaftar`) berfungsi tanpa broken link.
* Tampilan responsive pada desktop maupun layar mobile.
* Formulir pendaftaran berhasil memvalidasi data dan menyimpannya ke database MySQL.
* Pendaftaran dengan NISN yang sama ditolak oleh sistem.
* Data pendaftar dapat ditampilkan, diperbarui (biodata dan status seleksi), dan dihapus melalui antarmuka web.
