# UTS Pemrograman Web — NexaTech Solutions

**Nama:** Dandi Tri Mulyana  
**NIM:** 24552011308  
**Kelas:** TIF RP 24 CID B

## Deskripsi
NexaTech Solutions adalah website informasi perusahaan teknologi. Project 1 berisi halaman beranda, detail informasi, login, registrasi, dan menu utama. Project 2 menyediakan CRUD API untuk data layanan perusahaan.

## Teknologi
- PHP
- HTML, CSS, JavaScript
- Bootstrap 5.3.3
- JSON sebagai penyimpanan data dummy
- Postman untuk pengujian API

## Cara Menjalankan
1. Pastikan PHP sudah terpasang.
2. Buka terminal di folder project.
3. Jalankan `php -S localhost:8000`.
4. Buka `http://localhost:8000`.

## Endpoint API
Base URL: `http://localhost:8000/api/services.php`

| Method | Endpoint | Keterangan |
|---|---|---|
| GET | `/api/services.php` | Menampilkan semua layanan |
| GET | `/api/services.php?id=1` | Menampilkan satu layanan |
| POST | `/api/services.php` | Menambahkan layanan |
| PUT | `/api/services.php?id=1` | Memperbarui layanan |
| DELETE | `/api/services.php?id=1` | Menghapus layanan |

## Contoh Body POST (JSON)
```json
{
  "name": "Cloud Service",
  "icon": "bi-cloud",
  "summary": "Layanan penyimpanan cloud",
  "description": "Solusi penyimpanan data berbasis cloud.",
  "benefits": ["Akses fleksibel", "Penyimpanan terpusat"]
}
```

## Screenshot

## Dokumentasi Project 1 - Website

### 1. Homepage
![Homepage](screenshots/01-homepage.png)

### 2. Detail Layanan
![Detail](screenshots/02-detail.png)

### 3. Login
![Login](screenshots/03-login.png)

### 4. Registrasi
![Register](screenshots/04-register.png)

### 5. Menu Utama
![Menu](screenshots/05-menu.png)

## Dokumentasi Project 2 - CRUD API

### 1. GET - Membaca Data
![GET](screenshots/06-get.png)

### 2. POST - Menambahkan Data
![POST](screenshots/07-post.png)

### 3. PUT - Mengubah Data
![PUT](screenshots/08-put.png)

### 4. DELETE - Menghapus Data
![DELETE](screenshots/09-delete.png)
