# 📚 Blog UAS

Aplikasi **Blog UAS** adalah website blog berbasis **Laravel 12** yang dikembangkan sebagai proyek Ujian Akhir Semester (UAS). Aplikasi ini memungkinkan pengguna untuk melakukan registrasi, login, mengelola artikel dan kategori, serta menampilkan artikel yang telah dipublikasikan kepada pengunjung.

---

# ✨ Fitur

- ✅ Login
- ✅ Register
- ✅ Logout
- ✅ CRUD Artikel (Create, Read, Update, Delete)
- ✅ CRUD Kategori
- ✅ Upload Thumbnail Artikel
- ✅ CKEditor (Rich Text Editor)
- ✅ Status Artikel (Draft & Published)
- ✅ Pencarian Artikel
- ✅ Filter Artikel berdasarkan Kategori
- ✅ Halaman Detail Artikel
- ✅ Dashboard Admin

---

# 🛠️ Teknologi yang Digunakan

- Laravel 12
- PHP 8.2
- MySQL / MariaDB
- Bootstrap 5
- CKEditor 5
- Composer
- Node.js & NPM

---

# ⚙️ Cara Instalasi

Clone repository

```bash
git clone https://github.com/Zulkar260-ops/blog-uas.git
```

Masuk ke folder project

```bash
cd blog-uas
```

Install dependency

```bash
composer install
```

Copy file environment

```bash
cp .env.example .env
```

Generate application key

```bash
php artisan key:generate
```

Atur konfigurasi database pada file `.env`

Contoh:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=blog_uas
DB_USERNAME=root
DB_PASSWORD=
```

Jalankan migration dan seeder

```bash
php artisan migrate --seed
```

Buat storage link

```bash
php artisan storage:link
```

Install package frontend

```bash
npm install
```

Build asset

```bash
npm run build
```

Jalankan aplikasi

```bash
php artisan serve
```

---

# 👤 Akun Demo

Administrator

Email

```
admin@example.com
```

Password

```
password
```

> **Catatan:** Jika menggunakan data seeder bawaan. Jika menggunakan akun hasil registrasi sendiri, silakan login menggunakan akun yang telah dibuat.

---

# 📁 Struktur Fitur

- Manajemen Artikel
- Manajemen Kategori
- Manajemen Pengguna
- Halaman Publik
- Dashboard Admin

---

# 🚀 Cara Menggunakan

1. Register akun baru atau login.
2. Masuk ke Dashboard.
3. Tambahkan kategori.
4. Tambahkan artikel.
5. Pilih status **Published** agar artikel tampil di halaman utama.
6. Kelola artikel melalui Dashboard.

---

# 👨‍💻 Developer

**Nama :** (Zulkarnaen Lubis)

**Program Studi :** Teknik Informatika

**Universitas :** Universitas Malikussaleh

---

# 📄 Lisensi

Project ini dibuat untuk keperluan pembelajaran dan tugas Ujian Akhir Semester (UAS).
