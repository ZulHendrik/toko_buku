# 📦 Aplikasi CRUD Toko Buku (Laravel)

## 📌 Deskripsi

Aplikasi ini merupakan sistem berbasis web sederhana yang dibangun menggunakan *Laravel* untuk mengelola data buku.
Aplikasi ini memiliki fitur utama *CRUD (Create, Read, Update, Delete)* yang memungkinkan pengguna untuk menambah, melihat, mengedit, dan menghapus data buku seperti judul, penulis, harga, dan stok.

Aplikasi ini dibuat sebagai bagian dari pembelajaran Laravel untuk memahami konsep dasar pengelolaan data dan integrasi database.

---

## 🚀 Fitur Utama

* ✅ Menampilkan daftar buku
* ✅ Menambah data buku baru
* ✅ Mengedit data buku
* ✅ Menghapus data buku
* ✅ Penyimpanan data menggunakan MySQL

---

## 🛠️ Teknologi yang Digunakan

* Laravel
* PHP
* MySQL (XAMPP)
* HTML & CSS

---

## ⚙️ Cara Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/username/toko_buku.git
cd toko_buku
```

---

### 2. Install Dependency

```bash
composer install
```

---

### 3. Copy File Environment

```bash
cp .env.example .env
```

---

### 4. Konfigurasi Database

Buka file `.env`, lalu ubah konfigurasi berikut:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=toko_buku
DB_USERNAME=root
DB_PASSWORD=
```

---

### 5. Generate Application Key

```bash
php artisan key:generate
```

---

### 6. Migrasi Database

```bash
php artisan migrate
```

---

### 7. Jalankan Server

```bash
php artisan serve
```

Buka di browser:

```
http://127.0.0.1:8000/buku
```

---

## 📁 Struktur Project

* **Controller**: `BukuController`
* **Model**: `Buku`
* **View**: `resources/views/buku`
* **Route**: `routes/web.php`

---

## 📝 Catatan

* Pastikan Apache & MySQL di XAMPP sudah berjalan
* Database `toko_buku` harus dibuat terlebih dahulu di phpMyAdmin
* Pastikan konfigurasi database di file `.env` sudah sesuai
* Jalankan perintah `php artisan migrate` sebelum menggunakan aplikasi

---

## 👨‍💻 Developer

* Nama: Zul Hendrik
* NIM: (isi NIM kamu)
* Kelas: (isi kelas kamu)

---

## 📌 Penutup

Aplikasi CRUD Toko Buku ini dibuat untuk membantu memahami dasar penggunaan framework Laravel dalam membangun aplikasi web, khususnya dalam pengelolaan data menggunakan database MySQL.

Dengan aplikasi ini, diharapkan pengguna dapat memahami alur kerja MVC (Model, View, Controller) serta implementasi CRUD secara sederhana namun efektif.
