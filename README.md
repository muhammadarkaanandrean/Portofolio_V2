# Latihan 5b — RESTful API: POST Endpoint, Form Request Validation & Sanitasi

> **Pemrograman Web 2 · BE-2b · Endpoint pengiriman pesan kontak**

| | |
|---|---|
| **Nama** | Muhammad Arkaan Andrean |
| **NPM** | 24312242 |
| **Kelas** | IF 24 CX |
| **Mata Kuliah** | Pemrograman Web 2 |
| **Branch** | `Lat-5b_RestAPI_POST` |
| **Repository** | https://github.com/muhammadarkaanandrean/Portofolio_V2 |
| **Link Branch** | https://github.com/muhammadarkaanandrean/Portofolio_V2/tree/Lat-5b_RestAPI_POST |

## Roadmap

```
Lat-5a (RESTful API — GET) ✅
        ↓
Lat-5b (RESTful API — POST & Validasi)  ← LATIHAN INI
        ↓
Lat-6 (Integrasi Fetch ke Frontend)
```

## Endpoint

| Method | URL | Fungsi |
|---|---|---|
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

## Screenshot Pengujian

<!-- Simpan gambar di folder docs/ lalu hapus tanda komentar pada baris di bawah. -->

**Bukti 1 — Validasi gagal (422)**

<!-- ![POST 422](docs/lat5b-422.png) -->

**Bukti 2 — Berhasil (201 Created)**

<!-- ![POST 201](docs/lat5b-201.png) -->

**Bukti 3 — Data masuk ke tabel `messages` (`is_read = 0`)**

<!-- ![Tabel messages](docs/lat5b-db-messages.png) -->

## Cara Menjalankan

```bash
git clone https://github.com/muhammadarkaanandrean/Portofolio_V2.git
cd Portofolio_V2
git switch Lat-5b_RestAPI_POST

composer install
copy .env.example .env
php artisan key:generate
```

Atur koneksi MySQL di `.env` (`DB_DATABASE=portofolio_web`, dan seterusnya), lalu:

```bash
php artisan migrate:fresh --seed
php artisan route:clear
php artisan route:list --path=api/portfolio/messages
php artisan serve
```

Uji di Postman atau Thunder Client: `POST http://127.0.0.1:8000/api/portfolio/messages` dengan header `Accept: application/json` dan body **raw JSON**.

## Struktur File Latihan 5b

```
├── app/
│   ├── Http/
│   │   ├── Controllers/Api/PortfolioController.php   # + method storeMessage()
│   │   └── Requests/StoreMessageRequest.php           # aturan validasi dan pesan error
│   └── Models/Message.php                             # $fillable 4 kolom
└── routes/api.php                                     # + POST /messages dengan throttle:5,1
```

## Keamanan Repository

File `.env` berisi kredensial database dan `APP_KEY`, sehingga **tidak diunggah** ke GitHub. Yang ada di repository hanya `.env.example`.

## Penulis

**Muhammad Arkaan Andrean** — Informatika, Universitas Teknokrat Indonesia
