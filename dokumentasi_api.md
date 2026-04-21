# API Documentation
## News & Categories Endpoint

---

## Base URL
http://127.0.0.1:8000/api

---

# Categories API

## 1. GET /categories
Menampilkan semua data kategori

### Response Success (200)
```json
[
  {
    "id": 1,
    "name": "Teknologi"
  },
  {
    "id": 2,
    "name": "Olahraga"
  }
]
```

## 2. POST /categories
Menambahkan kategori baru

### Request Body
```json
{
  "name": "Politik"
}
```

### Response Success (200)
```json
{
  "message": "Kategori berhasil ditambahkan"
}
```

### Response Error (422)
```json
{
  "error": "Nama kategori sudah ada atau kosong"
}
```

## 3. PUT /categories/{id}
Mengupdate data kategori

### Request Body
```json
{
  "name": "Hiburan"
}
```

### Response Success (200)
```json
{
  "message": "Kategori berhasil diperbarui"
}
```

## 4. DELETE /categories/{id}
Menghapus kategori

### Response Success (200)
```json
{
  "message": "Kategori berhasil dihapus"
}
```

# News API

## 1. GET /news
Menampilkan semua data berita

### Response Success (200)
```json
[
  {
    "id": 1,
    "judul": "fsadjflakje",
    "gambar": "gambar.jpg",
    "isi": "asldkfjwairefjfasdklfjwoeifjsdkfjas;dklfja;sd",
    "created_at": "2021-05-05 00:00:00",
    "updated_at": "2021-05-05 00:00:00"
  }
]
```

## 2. GET /news/{id}
Menampilkan detail berita berdasarkan ID

### Response Success (200)
```json
[
  {
    "id": 1,
    "judul": "fsadjflakje",
    "gambar": "gambar.jpg",
    "isi": "asldkfjwairefjfasdklfjwoeifjsdkfjas;dklfja;sd",
    "created_at": "2021-05-05 00:00:00",
    "updated_at": "2021-05-05 00:00:00"
  }
]
```

## 3. POST /news
Menambahkan berita baru

### Request Body
```json
  {
    "judul": "Berita Hiburan Terbaru!",
    "gambar": "hiburan.jpg",
    "isi": "Pada tanggal 14 Maret 2026, tempat wisata ...",
    "created_at": "2021-05-12 00:00:00",
    "updated_at": "2021-05-12 00:00:00"
  }
```

### Response Success (200)
```json
{
  "message": "Berita berhasil ditambahkan"
}
```

## 4. PUT /news/{id}
Mengupdate berita

### Request Body
```json
  {
    "judul": "Update Berita!",
    "gambar": "hiburan.jpg",
    "isi": "Update isi berita ...",
    "created_at": "2021-05-12 00:00:00",
    "updated_at": "2021-05-12 00:00:00"
  }
```

### Response Success (200)
```json
{
  "message": "Berita berhasil diperbarui"
}
```

## 5. DELETE /news/{id}
Menghapus berita

### Response Success (200)
```json
{
  "message": "Berita berhasil dihapus"
}
```
