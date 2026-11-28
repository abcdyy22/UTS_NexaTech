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
Tambahkan screenshot halaman website dan hasil pengujian API pada bagian ini sebelum mengumpulkan tugas.
