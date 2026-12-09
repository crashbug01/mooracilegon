<p align="center"><img src="public/assetadmin/asset/logo_dindikbud-removebg-preview.png" alt="Logo DINDIKBUD Kota Cilegon"></p>

<h1 align="center">E-Sekolahku</h1>

<p align="center">
  Sistem pendukung keputusan untuk memetakan dan memprioritaskan kebutuhan sarana dan prasarana sekolah dasar di Kota Cilegon, dibangun dengan Laravel dan metode MOORA.
</p>

---

## Tentang Proyek

E-Sekolahku adalah prototipe aplikasi web yang dibuat untuk Dinas Pendidikan dan Kebudayaan (DINDIKBUD) Kota Cilegon. Tujuannya sederhana: membantu proses penilaian kebutuhan infrastruktur di sekolah dasar agar anggaran perbaikan bisa diarahkan ke sekolah yang benar-benar paling membutuhkan.

Selama ini penentuan prioritas sering bertumpu pada laporan yang tersebar dan penilaian yang sulit dibandingkan antar sekolah. Aplikasi ini mengumpulkan semuanya dalam satu tempat, lalu menghitung peringkat secara terukur memakai metode **Multi-Objective Optimization on the basis of Ratio Analysis (MOORA)**.

Kriteria penilaian tidak dikunci. Pengguna bebas menentukan indikator apa yang dipakai, misalnya tingkat kerusakan bangunan, ketersediaan laboratorium, atau rasio siswa terhadap ruang kelas, lengkap dengan bobot dan sifatnya (benefit atau cost). Hasilnya adalah daftar sekolah yang terurut dari prioritas tertinggi dan bisa dijelaskan, karena setiap tahap hitungnya dapat dilihat langsung di aplikasi.

## Daftar Isi

- [Fitur](#fitur)
- [Cara Kerja Perhitungan](#cara-kerja-perhitungan)
- [Tampilan Aplikasi](#tampilan-aplikasi)
- [Teknologi yang Digunakan](#teknologi-yang-digunakan)
- [Keahlian yang Dicakup Proyek Ini](#keahlian-yang-dicakup-proyek-ini)
- [Instalasi](#instalasi)
- [Cara Penggunaan](#cara-penggunaan)
- [Struktur Proyek](#struktur-proyek)
- [Daftar Route](#daftar-route)
- [Catatan Teknis dan Batasan Saat Ini](#catatan-teknis-dan-batasan-saat-ini)
- [Rencana Pengembangan](#rencana-pengembangan)

## Fitur

- **Kriteria yang dapat diatur sendiri.** Tambah, ubah, dan hapus kriteria beserta bobot dan sifatnya, tanpa perlu menyentuh kode.
- **Manajemen data sekolah.** Alternatif (sekolah) disimpan lengkap dengan nama dan alamat, dengan operasi tambah, ubah, dan hapus.
- **Matriks keputusan.** Nilai bisa dimasukkan satu per satu lewat dropdown, atau sekaligus lewat grid sekolah x kriteria yang langsung menampilkan nilai yang sudah ada.
- **Dashboard ringkasan.** Jumlah sekolah dan kriteria, total bobot, persentase kelengkapan matriks, daftar sel yang masih kosong, grafik nilai preferensi, dan lima prioritas teratas.
- **Login dan proteksi halaman.** Seluruh halaman admin hanya bisa dibuka setelah masuk. Pendaftaran akun dapat dimatikan lewat konfigurasi.
- **Perhitungan transparan.** Normalisasi, optimasi, dan perangkingan ditampilkan sebagai tabel terpisah, jadi hasil akhir bisa ditelusuri langkah demi langkah.
- **Peringkat otomatis.** Setiap perubahan data langsung tercermin di hasil, tanpa tombol hitung ulang.
- **Validasi input.** Isian wajib, rentang bobot, sifat (hanya benefit atau cost), dan keberadaan relasi data diperiksa di sisi server. Satu pasangan sekolah dan kriteria hanya boleh punya satu nilai, sehingga peringkat tidak terdistorsi data ganda.
- **Integritas data.** Menghapus sekolah atau kriteria ikut membersihkan nilai terkait di matriks lewat foreign key dengan aksi cascade.
- **Tabel interaktif.** Pencarian, pengurutan, dan paginasi bawaan DataTables pada seluruh tabel data.
- **Antarmuka responsif.** Halaman publik dan dashboard admin dapat dipakai di layar desktop maupun perangkat yang lebih kecil.

## Cara Kerja Perhitungan

Seluruh perhitungan MOORA dijalankan di tingkat database melalui SQL view, sehingga logika hitung terpusat di satu tempat dan selalu sinkron dengan data terbaru.

**1. Normalisasi.** Setiap nilai dibagi akar dari jumlah kuadrat seluruh nilai pada kriteria yang sama.

```
x*(ij) = x(ij) / sqrt( sum( x(ij)^2 ) )
```

**2. Optimasi.** Nilai ternormalisasi dikalikan bobot kriteria.

```
y(ij) = w(j) * x*(ij)
```

**3. Nilai preferensi.** Total nilai pada kriteria benefit dikurangi total nilai pada kriteria cost.

```
y(i) = sum( benefit ) - sum( cost )
```

**4. Perangkingan.** Sekolah diurutkan dari nilai preferensi terbesar. Jika ada nilai yang sama, sekolah tersebut mendapat peringkat yang sama.

Relasi antar objek di database:

| Objek | Jenis | Fungsi |
| --- | --- | --- |
| `alternatif` | Tabel | Data sekolah |
| `kriteria` | Tabel | Indikator, bobot, dan sifat (benefit atau cost) |
| `mkeputusan` | Tabel | Nilai sekolah pada tiap kriteria |
| `tkeputusan` | View | Matriks keputusan dengan nama sekolah dan kriteria |
| `normalisasi` | View | Hasil normalisasi |
| `optimasi` | View | Hasil normalisasi dikalikan bobot |
| `rangking` | View | Nilai preferensi dan peringkat akhir |

## Tampilan Aplikasi

### Beranda

<p align="center"><img src="assets/beranda.png" alt="Beranda"></p>

### Form Alternatif

Halaman untuk mendaftarkan sekolah baru ke dalam sistem.

<p align="center"><img src="assets/form_alternatif.png" alt="Form Alternatif"></p>

### Form Kriteria

Halaman untuk menentukan indikator penilaian, bobot, dan sifatnya.

<p align="center"><img src="assets/form_kriteria.png" alt="Form Kriteria"></p>

### Form Matriks Keputusan

Halaman untuk mengisi nilai sekolah pada setiap kriteria.

<p align="center"><img src="assets/form_mk.png" alt="Form Matriks Keputusan"></p>

### Tabel Alternatif

<p align="center"><img src="assets/tabel_alternatif.png" alt="Tabel Alternatif"></p>

### Tabel Kriteria

<p align="center"><img src="assets/tabel_kriteria.png" alt="Tabel Kriteria"></p>

### Tabel Matriks Keputusan

<p align="center"><img src="assets/tabel_mk.png" alt="Tabel Matriks"></p>

### Tabel Normalisasi

<p align="center"><img src="assets/tabel_normalisasi.png" alt="Tabel Normalisasi"></p>

### Tabel Optimasi

<p align="center"><img src="assets/tabel_optimasi.png" alt="Tabel Optimasi"></p>

### Tabel Perangkingan

Hasil akhir: daftar sekolah beserta nilai preferensi dan peringkatnya.

<p align="center"><img src="assets/tabel_perangkingan.png" alt="Tabel Perangkingan"></p>

## Teknologi yang Digunakan

| Lapisan | Teknologi |
| --- | --- |
| Bahasa | PHP 8.2 atau lebih baru |
| Framework | Laravel 12 (routing, Eloquent ORM, Blade, migration, validasi) |
| Database | MySQL 8 dengan SQL view dan window function |
| Antarmuka publik | Bootstrap 5.3, Bootstrap Icons, font Poppins dan Roboto Slab |
| Dashboard admin | SB Admin 2 (Bootstrap 4), Font Awesome, DataTables, Chart.js |
| Build tool | Vite 6, Tailwind CSS 4, Axios |
| Autentikasi | Laravel session auth, throttling login, CSRF |
| Kualitas kode | PHPUnit 11, Laravel Pint, EditorConfig |
| Lingkungan pengembangan | Laragon, Composer, npm |

## Keahlian yang Dicakup Proyek Ini

Proyek ini dikerjakan end-to-end, dari analisis kebutuhan sampai antarmuka yang bisa dipakai. Beberapa hal yang tercermin di dalamnya:

- **Pemodelan dan pemrograman database.** Merancang skema relasional dengan foreign key dan cascade, serta memindahkan logika perhitungan MOORA ke SQL view memakai subquery, agregasi bersyarat, dan `DENSE_RANK()`.
- **Pengembangan backend Laravel.** Pola MVC, Eloquent model untuk tabel maupun view, route model binding, validasi request, flash message, dan migration yang dapat dijalankan ulang.
- **Penerapan metode analitis.** Menerjemahkan metode pengambilan keputusan multikriteria menjadi fitur yang bisa dipakai oleh orang non-teknis.
- **Pengembangan antarmuka.** Template Blade yang dipecah menjadi komponen (sidebar, topbar, footer), tampilan responsif, dan tabel interaktif.
- **Pemahaman domain.** Merancang alur kerja berdasarkan kebutuhan nyata instansi pendidikan, bukan sekadar studi kasus teoretis.

## Instalasi

### Prasyarat

- PHP 8.2 atau lebih baru
- Composer
- MySQL 8 atau MariaDB 10.2 ke atas (dibutuhkan untuk window function)
- Node.js dan npm

### Langkah

```bash
# 1. Salin repositori
git clone <url-repositori> mooracilegon
cd mooracilegon

# 2. Pasang dependensi
composer install
npm install

# 3. Siapkan environment
cp .env.example .env
php artisan key:generate
```

Buat database kosong bernama `mooracilegon`, lalu sesuaikan bagian database di file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mooracilegon
DB_USERNAME=root
DB_PASSWORD=
```

Setelah itu jalankan migration dan server:

```bash
# 4. Buat tabel dan view, serta akun administrator awal
php artisan migrate --seed

# 5. (Opsional) isi data contoh agar hasil langsung terlihat
php artisan db:seed --class=DemoDataSeeder

# 6. Jalankan aplikasi
php artisan serve
```

Aplikasi dapat dibuka di `http://127.0.0.1:8000`. Masuk dengan akun awal `admin@esekolahku.test` dan kata sandi `password`, lalu segera ganti nilainya lewat variabel `ADMIN_EMAIL` dan `ADMIN_PASSWORD` di `.env` (sebelum seeder dijalankan) atau ubah kata sandinya setelah masuk.

Variabel tambahan di `.env`:

| Variabel | Fungsi | Bawaan |
| --- | --- | --- |
| `REGISTRATION_ENABLED` | Mengaktifkan halaman pendaftaran akun | `true` |
| `ADMIN_NAME`, `ADMIN_EMAIL`, `ADMIN_PASSWORD` | Akun awal yang dibuat seeder | lihat `.env.example` |

> Bila Anda sebelumnya sudah menjalankan versi lama, jalankan `php artisan migrate:fresh --seed` karena skema migration berubah (ada constraint unik dan `down()` yang lengkap). Perintah ini menghapus seluruh data.

> Proyek ini memerlukan MySQL (atau MariaDB setara), karena view perhitungan memakai fungsi `POW`, `SQRT`, dan `DENSE_RANK`. SQLite hanya dipakai oleh tes otomatis yang tidak menyentuh perhitungan.

## Cara Penggunaan

Urutan pengisian data penting karena matriks keputusan bergantung pada sekolah dan kriteria yang sudah ada.

**0. Masuk.**
Buka halaman Masuk dan login. Tombol Get Started di beranda juga mengarah ke dashboard setelah Anda login.

**1. Tentukan kriteria.**
Buka menu Form, lalu Kriteria. Isi nama indikator, bobot, dan sifatnya.

- Tulis sifat sebagai `benefit` jika nilai yang lebih besar dianggap lebih baik, atau `cost` jika nilai yang lebih besar dianggap lebih buruk.
- Bobot sebaiknya dibuat agar totalnya bernilai 1 (misalnya 0.3, 0.25, 0.2, 0.15, 0.1). Aplikasi tidak menormalkan bobot secara otomatis.

**2. Daftarkan sekolah.**
Buka Form, lalu Alternatif, dan isi nama sekolah beserta alamatnya.

**3. Isi matriks keputusan.**
Cara tercepat adalah Form, lalu Input Matriks Massal: satu grid berisi semua sekolah dan kriteria, sel kosong dilewati. Untuk mengubah satu nilai saja, gunakan Form Matriks Keputusan.

**4. Baca hasilnya.**
Dashboard menampilkan ringkasan dan peringatan bila matriks belum lengkap atau total bobot tidak bernilai 1. Menu Tabel menampilkan data masukan dan hasil tiap tahap:

- Matriks Keputusan: data mentah yang sudah dimasukkan
- Normalisasi: nilai setelah diseragamkan skalanya
- Optimasi: nilai setelah dikalikan bobot
- Perangkingan: nilai preferensi dan peringkat akhir

**5. Perbarui bila perlu.**
Setiap tabel menyediakan aksi ubah dan hapus. Peringkat akan menyesuaikan otomatis begitu data berubah.

> Pastikan setiap sekolah memiliki nilai pada semua kriteria. Dashboard akan menandai sel yang masih kosong, karena matriks yang tidak lengkap menghasilkan nilai preferensi yang tidak sebanding.

## Struktur Proyek

```
mooracilegon/
├── app/
│   ├── Http/Controllers/     # AuthController, DashboardController, PageController, alternatif, kriteria, mKeputusan, formsController, tablesController
│   └── Models/               # model untuk tabel dan view database
├── assets/                   # tangkapan layar untuk dokumentasi
├── database/
│   ├── migrations/           # skema tabel dan SQL view MOORA
│   └── seeders/              # akun admin awal dan data contoh
├── public/
│   └── assetadmin/           # tema SB Admin 2, logo, dan aset visual
├── resources/views/
│   ├── admin/                # layouts, forms, tables, edits, includes
│   └── user/                 # beranda, informasi, kontak, login, daftar
├── lang/id/                  # pesan validasi dan autentikasi berbahasa Indonesia
├── routes/web.php            # definisi seluruh route
└── tests/                    # kerangka pengujian PHPUnit
```

## Daftar Route

**Halaman publik**

| Method | URI | Keterangan |
| --- | --- | --- |
| GET | `/` | Beranda |
| GET | `/information` | Halaman informasi |
| GET | `/contact` | Halaman kontak |

**Autentikasi**

| Method | URI | Keterangan |
| --- | --- | --- |
| GET, POST | `/login` | Masuk |
| GET, POST | `/signup` | Daftar (bisa dimatikan) |
| POST | `/logout` | Keluar |

**Area admin (wajib login)**

| Method | URI | Keterangan |
| --- | --- | --- |
| GET | `/dashboard` | Ringkasan dan grafik |

**Formulir**

| Method | URI | Keterangan |
| --- | --- | --- |
| GET | `/form-alternatif` | Tambah sekolah |
| GET | `/form-kriteria` | Tambah kriteria |
| GET | `/form-mkeputusan` | Isi satu nilai matriks keputusan |
| GET | `/form-matriks-massal` | Isi banyak nilai sekaligus |

**Tabel dan hasil**

| Method | URI | Keterangan |
| --- | --- | --- |
| GET | `/tabel-alternatif` | Daftar sekolah |
| GET | `/tabel-kriteria` | Daftar kriteria |
| GET | `/tabel-mkeputusan` | Matriks keputusan |
| GET | `/tabel-normalisasi` | Hasil normalisasi |
| GET | `/tabel-optimasi` | Hasil optimasi |
| GET | `/tabel-rangking` | Peringkat akhir |

**Operasi data**

Setiap entitas (`alternatif`, `kriteria`, `mkeputusan`) memiliki empat operasi: simpan (`POST`), halaman ubah (`GET`), perbarui (`PUT`), dan hapus (`DELETE`).

## Catatan Teknis dan Batasan Saat Ini

- **Satu database sebagai sumber hitung.** Logika MOORA berada di SQL view. Ini menjaga hasil tetap konsisten, namun membuat aplikasi bergantung pada MySQL 8 atau MariaDB yang setara.
- **Belum ada pembagian peran.** Semua pengguna yang sudah login memiliki hak yang sama. Matikan `REGISTRATION_ENABLED` pada produksi agar hanya akun yang dibuat administrator yang bisa masuk.
- **Bobot tidak dinormalkan otomatis.** Aplikasi hanya memberi peringatan bila total bobot tidak bernilai 1.
- **Cakupan tes terbatas.** Tes otomatis saat ini mencakup akses dan proteksi halaman. Perhitungan MOORA diverifikasi terhadap hitungan independen, tetapi belum menjadi tes PHPUnit karena memerlukan MySQL.
- **Tangkapan layar pada README** diambil dari versi sebelumnya, sehingga detail seperti kolom pencarian di topbar dan footer dapat sedikit berbeda dari tampilan terbaru.

## Rencana Pengembangan

- Pembagian peran (administrator dan pengguna biasa)
- Ekspor hasil perangkingan ke PDF dan Excel
- Normalisasi bobot otomatis
- Pengujian otomatis untuk perhitungan MOORA pada MySQL
- Riwayat penilaian per periode agar perkembangan antar tahun bisa dibandingkan

## Lisensi

Proyek ini dibangun di atas kerangka Laravel yang berlisensi [MIT](https://opensource.org/licenses/MIT). Tema dashboard menggunakan SB Admin 2 dengan lisensinya masing-masing.
