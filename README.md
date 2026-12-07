# Latihan 6 — Integrasi Fetch API pada Frontend

> **Pemrograman Web 2 · Integrasi REST API dan antarmuka portofolio**

| | |
|---|---|
| **Nama** | Muhammad Arkaan Andrean |
| **NPM** | 24312242 |
| **Kelas** | IF 24 CX |
| **Mata Kuliah** | Pemrograman Web 2 |
| **Branch** | `Lat-6_FetchIntegrasi` |
| **Repository** | https://github.com/muhammadarkaanandrean/Portofolio_V2 |
| **Link Branch** | https://github.com/muhammadarkaanandrean/Portofolio_V2/tree/Lat-6_FetchIntegrasi |

## Roadmap

```
Lat-5a (RESTful API — GET) ✅
        ↓
Lat-5b (RESTful API — POST & Validasi) ✅
        ↓
Lat-6 (Integrasi Fetch ke Frontend) ← LATIHAN INI
```

## Integrasi Frontend

Halaman portofolio menggunakan Fetch API untuk mengambil profil, keahlian, proyek, dan sertifikat dari endpoint Laravel. Proyek dapat dicari berdasarkan judul, deskripsi, atau teknologi. Formulir kontak mengirim JSON dan menampilkan pesan validasi per field untuk respons HTTP 422. Widget GitHub menampilkan ringkasan repositori dan followers dari GitHub REST API.

Halaman menyediakan empty state ketika data sertifikat belum tersedia. Jalankan seeder agar profil, keahlian, dan proyek contoh tampil.

## Endpoint API

| Method | URL | Fungsi |
|---|---|---|
| `GET` | `/api/portfolio/profile` | Memuat profil |
| `GET` | `/api/portfolio/skills` | Memuat keahlian |
| `GET` | `/api/portfolio/projects` | Memuat proyek beserta keahlian |
| `GET` | `/api/portfolio/certificates` | Memuat sertifikat |
| `POST` | `/api/portfolio/messages` | Mengirim pesan dari formulir kontak |

Endpoint GET dari Latihan 5a (`/api/portfolio/profile`, `skills`, `projects`, `projects/{slug}`, `experiences`, `certificates`) tetap berfungsi.

### Body request (JSON)

```json
{
    "sender_name": "Budi Santoso",
    "sender_email": "budi.santoso@gmail.com",
    "subject": "Tawaran Wawancara Kerja Web Developer",
    "body": "Halo, kami telah mereview website portofolio Anda dan tertarik berdiskusi."
}
```

### Aturan validasi (`StoreMessageRequest`)

| Field | Aturan |
|---|---|
| `sender_name` | wajib, string, 3 sampai 100 karakter |
| `sender_email` | wajib, format email (`email:rfc,dns`), maksimal 255 karakter |
| `subject` | wajib, string, 3 sampai 150 karakter |
| `body` | wajib, string, 10 sampai 2000 karakter |

Pesan error ditulis dalam Bahasa Indonesia lewat method `messages()`.

### Kode status

| Status | Kapan terjadi |
|---|---|
| **201 Created** | Data valid dan pesan tersimpan ke tabel `messages` |
| **422 Unprocessable Entity** | Data tidak lolos validasi (respons berisi key `errors`) |
| **429 Too Many Requests** | Lebih dari 5 request dalam 1 menit dari IP yang sama |

Contoh respons **201**:

```json
{
    "status": "success",
    "message": "Pesan Anda berhasil dikirim! Terima kasih telah menghubungi saya.",
    "data": {
        "id": 1,
        "sender_name": "Budi Santoso",
        "sender_email": "budi.santoso@gmail.com",
        "subject": "Tawaran Wawancara Kerja Web Developer",
        "body": "Halo, kami telah mereview website portofolio Anda dan tertarik berdiskusi.",
        "created_at": "9 November 2026, 20:45"
    }
}
```

Contoh respons **422**:

```json
{
    "status": "error",
    "message": "Validasi data gagal. Silakan periksa kembali form isian Anda.",
    "errors": {
        "sender_name": ["Nama pengirim minimal terdiri dari 3 karakter."],
        "sender_email": ["Format alamat email tidak valid."],
        "subject": ["Subjek pesan wajib diisi."],
        "body": ["Isi pesan terlalu pendek, minimal 10 karakter agar maksud pesan jelas."]
    }
}
```

## Lapisan Keamanan

| Lapisan | Penerapan |
|---|---|
| Form Request | Validasi dipisahkan dari controller. Controller hanya dijalankan bila data valid |
| `$request->validated()` | Hanya field yang terdaftar di `rules()` yang diambil. Field liar seperti `is_read` atau `role` dibuang |
| Sanitasi anti-XSS | `strip_tags()` membuang tag HTML sebelum data disimpan |
| Mass assignment | Model `Message` memakai `$fillable` berisi 4 kolom saja, tanpa `is_read` |
| Rate limiting | `throttle:5,1` membatasi 5 request per menit per IP untuk mencegah spam |
| Status HTTP | 201 untuk resource baru, 422 untuk validasi gagal |

## Cara Menjalankan

```bash
git clone https://github.com/muhammadarkaanandrean/Portofolio_V2.git
cd Portofolio_V2
git switch Lat-6_FetchIntegrasi

composer install
copy .env.example .env
php artisan key:generate
npm install
```

Atur koneksi MySQL di `.env` (`DB_DATABASE=portofolio_web`, dan seterusnya), lalu:

```bash
php artisan migrate:fresh --seed
npm run build
```

Jalankan Laravel dan buka halaman portofolio:

```bash
php artisan serve
```

Untuk pengembangan frontend dengan hot reload, jalankan `npm run dev` di terminal terpisah.

## Struktur Utama

```
├── app/
│   ├── Http/
│   │   ├── Controllers/Api/PortfolioController.php   # + method storeMessage()
│   │   └── Requests/StoreMessageRequest.php           # aturan validasi dan pesan error
│   └── Models/Message.php                             # $fillable 4 kolom
├── resources/
│   ├── js/portfolio.js                                # Fetch, rendering, pencarian, dan form kontak
│   └── views/welcome.blade.php                        # halaman portofolio
└── routes/api.php                                     # endpoint /api/portfolio/*
```

## Keamanan Repository

File `.env` berisi kredensial database dan `APP_KEY`, sehingga **tidak diunggah** ke GitHub. Yang ada di repository hanya `.env.example`.

## Penulis

**Muhammad Arkaan Andrean** — Informatika, Universitas Teknokrat Indonesia
