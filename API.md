# Portal Berita - API Documentation

## Overview
This document describes the API endpoints and request/response formats for Portal Berita.

## Base URL
```
http://localhost/portal_berita/
```

## Endpoints

### 1. Save Article (Create)
**Endpoint:** `POST /process.php`

**Request:**
```
action=save
judul=Article Title
kategori=Nasional
penulis=Author Name
gambar=https://example.com/image.jpg (optional)
konten=<p>Article content HTML</p>
```

**Response:**
```json
{
  "success": true,
  "message": "Berita berhasil disimpan!",
  "id": "507f1f77bcf86cd799439011"
}
```

**Error Response:**
```json
{
  "success": false,
  "message": "Error message here"
}
```

---

### 2. Update Article (Update)
**Endpoint:** `POST /process.php`

**Request:**
```
action=update
id=507f1f77bcf86cd799439011
judul=Updated Title
kategori=Teknologi
penulis=Author Name
gambar=https://example.com/new-image.jpg
konten=<p>Updated content</p>
```

**Response:**
```json
{
  "success": true,
  "message": "Berita berhasil diupdate!"
}
```

**Error Response:**
```json
{
  "success": false,
  "message": "Error: Invalid ID"
}
```

---

### 3. Delete Article (Delete)
**Endpoint:** `POST /process.php`

**Request:**
```
action=delete
id=507f1f77bcf86cd799439011
```

**Response:**
```json
{
  "success": true,
  "message": "Berita berhasil dihapus!"
}
```

**Error Response:**
```json
{
  "success": false,
  "message": "Berita tidak ditemukan"
}
```

---

## HTTP Status Codes

| Code | Meaning |
|------|---------|
| 200 | OK - Request successful |
| 400 | Bad Request - Invalid parameters |
| 404 | Not Found - Resource not found |
| 500 | Internal Server Error - Database error |

---

## JavaScript Usage Examples

### Save Article
```javascript
const formData = new FormData(document.querySelector('#formTambah'));

fetch('process.php', {
    method: 'POST',
    body: formData
})
.then(response => response.json())
.then(data => {
    if (data.success) {
        console.log('Article saved:', data.id);
        window.location.href = 'index.php';
    }
});
```

### Update Article
```javascript
const formData = new FormData(document.querySelector('#formEdit'));

fetch('process.php', {
    method: 'POST',
    body: formData
})
.then(response => response.json())
.then(data => {
    if (data.success) {
        console.log('Article updated');
        window.location.href = 'index.php';
    }
});
```

### Delete Article
```javascript
const id = '507f1f77bcf86cd799439011';

fetch('process.php', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
    },
    body: `action=delete&id=${id}`
})
.then(response => response.json())
.then(data => {
    if (data.success) {
        console.log('Article deleted');
        location.reload();
    }
});
```

---

## Database Queries

### Get All Articles
```php
$articles = $collection->find([], ['sort' => ['tanggal_dibuat' => -1]]);
```

### Search Articles
```php
$results = $collection->find([
    '$or' => [
        ['judul' => ['$regex' => 'search term', '$options' => 'i']],
        ['konten' => ['$regex' => 'search term', '$options' => 'i']]
    ]
]);
```

### Get Article by ID
```php
$objectId = new MongoDB\BSON\ObjectId('507f1f77bcf86cd799439011');
$article = $collection->findOne(['_id' => $objectId]);
```

### Get Articles by Category
```php
$articles = $collection->find(['kategori' => 'Nasional']);
```

---

## Field Descriptions

| Field | Type | Required | Description |
|-------|------|----------|-------------|
| judul | String | Yes | Article title (max 255 chars) |
| kategori | String | Yes | Article category |
| penulis | String | Yes | Author name |
| gambar | String | No | Image URL |
| konten | String | Yes | Article content (HTML) |
| tanggal_dibuat | String | Auto | Creation timestamp |
| tanggal_diupdate | String | Auto | Last update timestamp |
| status | String | Auto | Publication status |

---

## Validation Rules

1. **Judul** - Must not be empty, max 255 characters
2. **Kategori** - Must be one of predefined categories
3. **Penulis** - Must not be empty, max 100 characters
4. **Gambar** - Must be valid URL if provided
5. **Konten** - Must not be empty, supports HTML

---

## Error Handling

All errors return JSON response with `success: false` and descriptive `message`.

```json
{
  "success": false,
  "message": "Specific error message"
}
```

Common errors:
- "ID tidak valid" - Invalid MongoDB ObjectId
- "Error: Connection failed" - Database connection issue
- "Tidak ada perubahan" - No fields were updated
- "Berita tidak ditemukan" - Article not found

---

## Rate Limiting

Currently no rate limiting implemented. Consider adding for production.

---

## Authentication

Currently no authentication required. Implement user authentication for production.

---

## CORS

CORS is not enabled. Same-origin requests only.

---

## Version History

- **v1.0** (2026-05-30) - Initial release
  - Basic CRUD operations
  - MongoDB integration
  - Bootstrap 5 UI
