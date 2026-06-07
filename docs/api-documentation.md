# LevelUp REST API Documentation

Base URL lokal:

```text
http://127.0.0.1:8000/api
```

Gunakan header:

```text
Accept: application/json
Content-Type: application/json
Authorization: Bearer {token}
X-API-KEY: levelup-secret-key
```

## Auth

### Register

`POST /api/register`

Body:

```json
{
  "name": "API Mahasiswa",
  "email": "api-mahasiswa@example.test",
  "password": "password",
  "password_confirmation": "password",
  "role": "mahasiswa"
}
```

Role register yang diizinkan: `mahasiswa`, `masyarakat`.

Response `201`:

```json
{
  "success": true,
  "message": "Register berhasil.",
  "data": {
    "token": "...",
    "role": "mahasiswa",
    "user": {}
  }
}
```

### Login

`POST /api/login`

Body:

```json
{
  "email": "api-mahasiswa@example.test",
  "password": "password",
  "device_name": "postman"
}
```

### Current User

`GET /api/me`

Auth: Bearer Token.

### Logout

`POST /api/logout`

Auth: Bearer Token. Menghapus token aktif.

### Revoke All Tokens

`POST /api/tokens/revoke`

Auth: Bearer Token. Menghapus seluruh token user.

## API Key Endpoint

`GET /api/secure-ping`

Header:

```text
X-API-KEY: levelup-secret-key
```

Jika API key salah, response `401`.

## Basic Auth Endpoint

`GET /api/admin/stats/basic`

Auth: HTTP Basic Auth dengan email/password admin.

## Missions

Auth: Bearer Token.

### List

`GET /api/missions`

Query optional: `status`, `category_id`, `per_page`.

Mahasiswa hanya menerima mission `Open` yang belum diambil.
UMKM hanya menerima mission miliknya.
Admin menerima seluruh mission.

### Detail

`GET /api/missions/{id}`

### Create Mission

`POST /api/missions`

Auth role: `masyarakat`.

Body:

```json
{
  "category_id": 1,
  "title": "Buat Feed Instagram",
  "description": "Buat 3 desain feed promosi produk.",
  "umkm_name": "Dapur Lokal",
  "difficulty": "sedang",
  "ends_at": "2026-06-01 17:00:00"
}
```

XP otomatis:

- `mudah`: 50 XP
- `sedang`: 75 XP
- `sulit`: 100 XP

### Update Mission

`PUT /api/missions/{id}`

Auth role: admin, atau UMKM pemilik mission jika status masih `draft`/`archived`.

### Delete Mission

`DELETE /api/missions/{id}`

Auth role: admin.

### Approve Mission

`POST /api/missions/{id}/approve`

Auth role: admin.

### Reject Mission

`POST /api/missions/{id}/reject`

Auth role: admin.

Body:

```json
{
  "rejection_reason": "Scope mission perlu dibuat lebih jelas."
}
```

## Mission Flow

### Take Mission

`POST /api/missions/{id}/take`

Auth role: mahasiswa.

Rule: 1 mission hanya bisa diambil 1 mahasiswa.

### Update Progress

`POST /api/missions/{id}/progress`

Auth role: mahasiswa.

Body:

```json
{
  "progress_percent": 50,
  "progress_note": "Draft awal sudah selesai."
}
```

### Submit Result

`POST /api/missions/{id}/submit`

Auth role: mahasiswa.

Body JSON:

```json
{
  "project_url": "https://example.com/result",
  "notes": "Hasil siap direview."
}
```

Untuk upload file gunakan `multipart/form-data` field `result_file`.

### Review Mission

`POST /api/missions/{id}/review`

Auth role: masyarakat pemilik mission atau admin.

Body:

```json
{
  "mission_submission_id": 1,
  "status": "approved",
  "rating": 5,
  "feedback": "Hasil sudah sesuai."
}
```

## Categories

Auth: Bearer Token.

`GET /api/categories`

Admin only:

`POST /api/categories`

`PUT /api/categories/{id}`

`DELETE /api/categories/{id}`

Body:

```json
{
  "name": "Design",
  "description": "Logo, poster, dan konten visual.",
  "icon": "DS",
  "badge_color": "#eef2ff",
  "text_color": "#4338ca"
}
```

## Reviews

`GET /api/reviews`

`POST /api/reviews`

Auth role POST: masyarakat/admin.

Body sama seperti endpoint review mission.

## Badges

`GET /api/badges`

`GET /api/my-badges`

`my-badges` menampilkan total XP, current level, progress badge berikutnya, dan badge yang sudah terbuka.

## Profile

`GET /api/profile`

`PUT /api/profile`

Body:

```json
{
  "name": "Nama Baru",
  "email": "nama-baru@example.test"
}
```

## Admin

`GET /api/admin/stats`

Auth role: admin + Bearer Token.

`GET /api/admin/users`

Auth role: admin + Bearer Token.

`PUT /api/admin/users/{id}`

Auth role: admin + Bearer Token.

Body:

```json
{
  "name": "Nama User",
  "email": "user@example.test",
  "role": "mahasiswa"
}
```

`DELETE /api/admin/users/{id}`

Auth role: admin + Bearer Token.

## YouTube External API

Konfigurasi:

```text
YOUTUBE_API_KEY=
YOUTUBE_NIB_VIDEO_ID=Gh2IJGcG7_c
```

### Search Video

`GET /api/youtube/search?q=UMKM`

Response minimal:

```json
{
  "success": true,
  "message": "Daftar video YouTube.",
  "data": [
    {
      "videoId": "Gh2IJGcG7_c",
      "title": "Judul video",
      "description": "Deskripsi video",
      "thumbnail": "https://i.ytimg.com/vi/Gh2IJGcG7_c/hqdefault.jpg",
      "channelTitle": "Nama Channel",
      "publishedAt": "2024-01-01T00:00:00Z",
      "videoUrl": "https://www.youtube.com/watch?v=Gh2IJGcG7_c"
    }
  ]
}
```

### Detail Video

`GET /api/youtube/video/Gh2IJGcG7_c`

### Rekomendasi Video Edukasi UMKM

`GET /api/youtube/recommendations`

Endpoint ini mencari video berdasarkan keyword: `UMKM`, `bisnis online`, `digital marketing`, `branding usaha`, dan `strategi pemasaran`.

## Seeder untuk Postman

Jalankan:

```bash
php artisan db:seed --class=ApiTestingSeeder
```

Credential sample:

```text
api-admin@levelup.test / password
api-umkm@levelup.test / password
api-mahasiswa@levelup.test / password
```
