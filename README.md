# Latihan 5a — RESTful API: GET Endpoints Portofolio Publik

> **Pemrograman Web 2 · BE-2a · Merancang dan membangun RESTful API (GET)**

| | |
|---|---|
| **Nama** | Muhammad Arkaan Andrean |
| **NPM** | 24312242 |
| **Kelas** | IF 24 CX |
| **Mata Kuliah** | Pemrograman Web 2 |
| **Branch** | `Lat-5a_RestAPI_GET` |
| **Repository** | https://github.com/muhammadarkaanandrean/Portofolio_V2 |
| **Link Branch** | https://github.com/muhammadarkaanandrean/Portofolio_V2/tree/Lat-5a_RestAPI_GET |

## Roadmap

```
Lat-4b (Database Migration & Seeder) ✅
        ↓
Lat-5a (RESTful API — GET)  ← LATIHAN INI
        ↓
Lat-5b (RESTful API — POST & Validasi) → Lat-6 (Integrasi Fetch Frontend)
```

## Endpoint API

Semua endpoint bersifat **GET** (hanya membaca), tanpa autentikasi, dengan prefix `/api/portfolio`.

| Endpoint | Fungsi | Status |
|---|---|---|
| `GET /api/portfolio/profile` | Profil pemilik portofolio | 200 (404 jika data profil kosong) |
| `GET /api/portfolio/skills` | Daftar skill per kategori | 200 |
| `GET /api/portfolio/projects` | Daftar proyek beserta skill-nya | 200 |
| `GET /api/portfolio/projects/{slug}` | Detail satu proyek | 200, atau 404 jika slug tidak ada |
| `GET /api/portfolio/experiences` | Pendidikan dan pengalaman | 200 |
| `GET /api/portfolio/certificates` | Sertifikat dan penghargaan | 200 |

### Format respons

Semua respons memakai "amplop" yang konsisten supaya mudah diproses frontend:

```json
{
    "status": "success",
    "message": "Data profil berhasil diambil.",
    "data": { }
}
```

Respons error memakai `"status": "error"`, `message` yang menjelaskan masalah, dan `"data": null`. Field internal seperti `created_at` dan `updated_at` tidak ditampilkan.

## Screenshot Pengujian

<!-- Simpan gambar di folder docs/ lalu hapus tanda komentar pada baris di bawah. -->

**1. Profil — 200 OK**

<!-- ![GET profile](docs/lat5a-profile.png) -->

**2. Skills — 200 OK**

<!-- ![GET skills](docs/lat5a-skills.png) -->

**3. Projects (memuat array `skills`) — 200 OK**

<!-- ![GET projects](docs/lat5a-projects.png) -->

**4. Detail proyek (slug valid) — 200 OK**

<!-- ![GET project detail](docs/lat5a-project-detail.png) -->

**5. Detail proyek (slug tidak ada) — 404 Not Found**

<!-- ![GET project 404](docs/lat5a-project-404.png) -->

**6. Experiences — 200 OK**

<!-- ![GET experiences](docs/lat5a-experiences.png) -->

**7. Certificates — 200 OK**

<!-- ![GET certificates](docs/lat5a-certificates.png) -->

**8. Halaman welcome dengan panel API Status**

<!-- ![Panel API Status](docs/lat5a-welcome.png) -->

## Cara Menjalankan

```bash
git clone https://github.com/muhammadarkaanandrean/Portofolio_V2.git
cd Portofolio_V2
git switch Lat-5a_RestAPI_GET

composer install
copy .env.example .env
php artisan key:generate
```

Atur koneksi MySQL di `.env` (`DB_CONNECTION=mysql`, `DB_DATABASE=portofolio_web`, dan seterusnya), lalu:

```bash
php artisan migrate:fresh --seed
php artisan route:clear
php artisan route:list --path=api/portfolio
php artisan serve
```

Buka `http://127.0.0.1:8000/api/portfolio/profile` atau uji dengan Postman / Thunder Client. Gunakan header `Accept: application/json` pada setiap pengujian.

## Mengaktifkan Routing API: Laravel 10 vs 11+

- **Laravel 10:** `routes/api.php` sudah ada sejak instalasi dan didaftarkan otomatis lewat `app/Http/Kernel.php`. Tidak ada langkah tambahan.
- **Laravel 11 dan seterusnya** (project ini memakai Laravel 13): skeleton dibuat ramping sehingga `routes/api.php` **tidak ada** secara bawaan. File itu dibuat dengan perintah `php artisan install:api`. Perintah ini membuat `routes/api.php`, mendaftarkannya di `bootstrap/app.php` pada `withRouting(api: ...)`, memasang Laravel Sanctum, dan menjalankan migrasi `personal_access_tokens`. Setelah itu `php artisan route:list --path=api` menampilkan rute API.

Rute di `routes/api.php` otomatis berprefix `/api` dan memakai middleware `api` yang **stateless** (tanpa session dan CSRF). Karena itu endpoint API tidak boleh ditaruh di `routes/web.php`, sebab request JavaScript akan ditolak dengan error 419 (CSRF token mismatch).

## N+1 Query Problem dan Eager Loading

Masalah N+1 terjadi saat aplikasi mengambil sekumpulan data induk (misalnya 10 proyek) dengan 1 query, lalu untuk setiap proyek menjalankan 1 query tambahan untuk data relasinya (skill). Totalnya 1 + 10 = 11 query. Bila proyeknya 100, jadi 101 query. Semakin banyak data, API semakin lambat, terutama bila database berada di server lain yang punya latensi jaringan.

Solusinya **eager loading** dengan `with()`. Pada project ini `Project::with('skills')->get()` hanya menjalankan 2 query: satu untuk semua proyek, satu untuk semua skill milik proyek-proyek tersebut, berapa pun jumlah proyeknya. Karena itu method `projects()` dan `projectDetail()` memakai `with('skills')`.

## Struktur File Latihan 5a

```
├── app/Http/Controllers/Api/PortfolioController.php   # 6 method GET, return JsonResponse
├── routes/api.php                                     # grup prefix "portfolio"
└── resources/views/
    ├── welcome.blade.php                              # memanggil panel API status
    └── partials/api-status.blade.php                  # panel bukti pengerjaan
```

## Keamanan

File `.env` berisi kredensial database dan `APP_KEY`, sehingga **tidak diunggah** ke GitHub. Yang ada di repository hanya `.env.example`.

## Penulis

**Muhammad Arkaan Andrean** — Informatika, Universitas Teknokrat Indonesia
