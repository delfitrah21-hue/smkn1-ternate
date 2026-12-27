# Website SMK Negeri 1 Kota Ternate

Aplikasi informasi sekolah berbasis Laravel 12, PHP 8.2 dari XAMPP, MySQL, Blade, dan Bootstrap 5. Antarmuka publik memakai Blade dan CSS lokal; Bootstrap dimuat dari CDN.

## Menjalankan di macOS dengan XAMPP

1. Jalankan **MySQL** dari XAMPP Manager.
2. Pastikan database `smkn1_ternate` tersedia. Pada workspace awal, database tersebut sudah dibuat dengan charset `utf8mb4`.
3. Dari Terminal, masuk ke folder proyek:

   ```bash
   cd /Users/delfitrah/Documents/belajar/smkn1-ternate
   ```

4. Jalankan server Laravel:

   ```bash
   /Applications/XAMPP/xamppfiles/bin/php artisan serve --host=127.0.0.1 --port=8000
   ```

5. Buka `http://127.0.0.1:8000`.

Konfigurasi lokal ada di `.env` dan tidak boleh dimasukkan ke repositori. Nilai database yang dipakai adalah `DB_CONNECTION=mysql`, host `127.0.0.1`, port `3306`, database `smkn1_ternate`, pengguna XAMPP `root`. Jika kata sandi root MySQL di komputer berbeda, sesuaikan `DB_PASSWORD` di `.env`.

## Akun administrator

Buat akun admin dari Terminal dengan perintah interaktif berikut:

```bash
/Applications/XAMPP/xamppfiles/bin/php artisan app:make-admin
```

Perintah meminta nama, email, dan kata sandi secara privat. Kata sandi minimal 12 karakter dan di-hash oleh Laravel sebelum disimpan. Kemudian masuk di `http://127.0.0.1:8000/admin/login`.

## Halaman publik yang tersedia

- `/` beranda
- `/profil` profil sekolah
- `/program-keahlian` daftar jurusan dan `/program-keahlian/{slug}` detail
- `/berita` daftar berita dan `/berita/{slug}` detail
- `/galeri` dokumentasi foto/video
- `/akademik` kalender kegiatan
- `/ppdb` informasi penerimaan siswa baru
- `/kontak` informasi sekolah dan formulir pesan

Data yang belum dimasukkan administrator ditampilkan sebagai keadaan kosong; identitas, jurusan, jadwal, dan berita sekolah tidak diisi dengan data rekaan.

## Struktur data

Migration berada di `database/migrations`, model Eloquent di `app/Models`, dan halaman publik berada di `resources/views/website`.

| Tabel | Fungsi dan relasi utama |
|---|---|
| `users` | Akun admin; peran bawaan `user`, akun admin dibuat secara eksplisit melalui Artisan |
| `departments` | Program keahlian; berelasi dengan guru dan berita |
| `teachers` | Data guru dan tenaga kependidikan; opsional terkait ke program keahlian |
| `news_categories` | Kategori berita |
| `news` | Berita; terkait ke penulis, kategori, dan program keahlian |
| `announcements` | Pengumuman dengan waktu mulai/akhir |
| `galleries` | Foto/video; dapat terkait ke berita |
| `school_profiles` | Identitas, sejarah, visi-misi, fasilitas, dan sambutan; `profile_key` menjaga satu profil utama |
| `ppdb_information` | Informasi PPDB dan jadwal penerimaan |
| `academic_events` | Agenda dan kalender akademik |
| `contacts` | Pesan formulir pengunjung dan status tindak lanjut |
| `settings` | Pengaturan situs berbentuk key-value |

Terapkan perubahan skema dengan:

```bash
/Applications/XAMPP/xamppfiles/bin/php artisan migrate
```

Isi profil dasar dan kategori berita dengan:

```bash
/Applications/XAMPP/xamppfiles/bin/php artisan db:seed
```

Seeder aman dijalankan kembali: hanya membuat profil utama dan kategori yang belum ada. Seeder tidak membuat akun administrator.

## Perlindungan yang sudah dipasang

- Middleware `auth` dan `admin` melindungi dashboard.
- Form login dibatasi 5 percobaan per menit, session diperbarui setelah login, dan logout menginvalidasi session.
- Formulir kontak memiliki CSRF, validasi server, dan pembatasan kirim 5 pesan per menit.
- Unggahan sampul berita membatasi tipe JPG/PNG/WebP dan ukuran 4 MB.
- Status publikasi memisahkan draf dari konten yang boleh dibaca pengunjung.

## Tahap implementasi

Selesai pada checkpoint saat ini: proyek Laravel/MySQL, migration dan model inti, halaman publik, autentikasi admin, dashboard statistik, serta pengelolaan berita, program keahlian, guru, pengumuman, galeri, profil sekolah, PPDB, kalender akademik, pesan pengunjung, dan pengaturan situs. Langkah berikutnya adalah mengisi data sekolah terverifikasi, membuat akun administrator, dan melanjutkan pemeriksaan alur CRUD dengan akun tersebut.
