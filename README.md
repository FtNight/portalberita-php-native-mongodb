# Portal Berita - News Portal Application

A modern, responsive news portal built with PHP, MongoDB, and Bootstrap 5. Features include complete CRUD operations, rich text editing, and a beautiful UI.

## 📋 Features

- ✅ **Beranda (Home)** - Display all news articles in a beautiful grid layout
- ✅ **Tambah (Add)** - Add new articles with rich text editor
- ✅ **Edit** - Edit existing articles
- ✅ **Delete** - Remove articles
- ✅ **Simpan (Save)** - Automatically save articles to MongoDB
- ✅ **Update** - Update article information
- ✅ **Menampilkan/Search** - Search articles by title or content
- ✅ **Responsive Design** - Works on all devices (Mobile, Tablet, Desktop)
- ✅ **Rich Text Editor** - Summernote editor for article content
- ✅ **Bootstrap 5** - Modern CSS framework
- ✅ **MongoDB Integration** - NoSQL database for scalability

## 🛠️ Requirements

- PHP 7.4+
- MongoDB Community Server (or Atlas)
- Composer
- Web Server (Apache/Nginx)

## 📦 Installation

### 1. Prerequisites Setup

**MongoDB Installation:**
- Download from: https://www.mongodb.com/try/download/community
- Install and ensure MongoDB service is running
- Default connection: `mongodb://localhost:27017`

**XAMPP Setup:**
- Start Apache and MySQL (if needed) from XAMPP Control Panel
- Ensure PHP version is 7.4 or higher

### 2. Project Setup

```bash
# Navigate to htdocs
cd C:\xampp\htdocs\portal_berita

# Install dependencies
composer install

# Verify MongoDB driver
php -m | findstr mongodb
```

### 3. Database Setup

MongoDB will automatically create the database (`portal_berita`) and collection (`berita`) on first use.

### 4. Start the Application

```bash
# Option 1: Using XAMPP
- Start Apache from XAMPP Control Panel
- Open browser: http://localhost/portal_berita

# Option 2: Using PHP Built-in Server
php -S localhost:8000
# Open browser: http://localhost:8000
```

## 📁 Project Structure

```
portal_berita/
├── index.php              # Home page - Display all articles
├── tambah.php             # Add new article form
├── edit.php               # Edit existing article form
├── detail.php             # Article detail view
├── process.php            # Handle CRUD operations
├── config.php             # Database configuration
├── composer.json          # Dependencies
├── css/
│   └── style.css          # Custom CSS styles
├── js/
│   └── script.js          # Custom JavaScript
├── vendor/                # Composer packages
└── README.md              # This file
```

## 🎯 Usage Guide

### Home Page (Beranda)
1. Open `http://localhost/portal_berita`
2. View all published articles in grid format
3. Use search bar to find articles by title or content
4. Click "Selengkapnya" to view full article details

### Add Article (Tambah)
1. Click "Tambah Berita" button in navigation
2. Fill in the form:
   - **Judul** - Article title
   - **Kategori** - Select category (Nasional, Internasional, etc.)
   - **Penulis** - Author name
   - **Gambar** - Image URL (optional)
   - **Konten** - Article content (with rich text editor)
3. Click "Simpan Berita" to save

### Edit Article (Edit)
1. From home page or detail page, click "Edit" button
2. Modify the article information
3. Click "Update Berita" to save changes
4. Update timestamp will be automatically recorded

### View Article Details (Detail)
1. Click "Selengkapnya" on any article card
2. View full article with all metadata
3. See related articles in the sidebar
4. Use action buttons to Edit or Delete

### Delete Article (Delete)
1. Click "Hapus" button on article card OR
2. Click "Hapus Berita" on article detail page
3. Confirm deletion
4. Article will be permanently removed

### Search Articles (Search)
1. On home page, enter search keyword in search box
2. Click "Cari" button
3. Results will show matching articles by title or content
4. Clear search to view all articles

## 📊 Article Categories

Available categories:
- Nasional (National)
- Internasional (International)
- Olahraga (Sports)
- Teknologi (Technology)
- Bisnis (Business)
- Hiburan (Entertainment)
- Kesehatan (Health)
- Lainnya (Others)

## 🗄️ Database Schema (MongoDB)

```json
{
  "_id": ObjectId,
  "judul": "Article Title",
  "kategori": "Nasional",
  "penulis": "Author Name",
  "gambar": "https://example.com/image.jpg",
  "konten": "<p>Rich HTML content...</p>",
  "tanggal_dibuat": "2026-05-30 10:30:45",
  "tanggal_diupdate": "2026-05-30 11:00:00",
  "status": "published"
}
```

## 🎨 Design Features

- **Gradient Header** - Eye-catching purple gradient background
- **Responsive Cards** - Hover effects and smooth transitions
- **Rich Text Editor** - Summernote for content creation
- **Search Functionality** - Real-time article filtering
- **Bootstrap 5** - Mobile-first responsive design
- **Font Awesome Icons** - Professional iconography
- **Dark Footer** - Consistent branding

## 🔧 Configuration

Edit `config.php` to modify:

```php
// MongoDB connection URI
$mongoUri = 'mongodb://localhost:27017';

// Database name
$database = $mongoClient->portal_berita;

// Collection name
$collection = $database->berita;
```

## 🐛 Troubleshooting

### MongoDB Connection Error
```
Error: Failed to connect to MongoDB
Solution: 
1. Ensure MongoDB service is running
2. Check MongoDB connection string in config.php
3. Verify MongoDB is listening on port 27017
```

### Image Preview Not Working
```
Error: Image preview not displaying
Solution:
1. Use valid HTTPS/HTTP image URLs
2. Check CORS settings if using external images
3. Verify image URL is accessible
```

### Rich Text Editor Not Loading
```
Error: Summernote editor not appearing
Solution:
1. Check CDN connection for summernote library
2. Verify jQuery is loaded before summernote
3. Check browser console for JavaScript errors
```

### Empty Database
```
Issue: No articles showing on home page
Solution:
1. Click "Tambah Berita" to add first article
2. Verify MongoDB connection in config.php
3. Check database and collection names match
```

## 📝 File Descriptions

| File | Purpose |
|------|---------|
| `index.php` | Home page with article listing and search |
| `tambah.php` | Form for adding new articles |
| `edit.php` | Form for editing existing articles |
| `detail.php` | Full article view with metadata |
| `process.php` | Backend for save, update, delete operations |
| `config.php` | Database configuration and helper functions |

## 🔐 Security Notes

- Input sanitization: `sanitizeInput()` removes HTML/scripts
- MongoDB ObjectId validation before queries
- CSRF protection recommended for production
- Consider adding user authentication for admin access

## 🚀 Performance Tips

1. Add MongoDB indexes on `judul`, `kategori`, and `tanggal_dibuat`
2. Implement pagination for large datasets
3. Add caching for frequently accessed articles
4. Optimize image sizes before uploading

## 📜 License

This project is free to use and modify for personal/commercial projects.

## 👨‍💻 Author

Created with ❤️ for news portal applications

## 📞 Support

For issues or questions:
1. Check this README
2. Review MongoDB documentation
3. Check browser console for errors
4. Verify all dependencies are installed

---

**Version:** 1.0
**Last Updated:** May 30, 2026
**Status:** Fully Functional ✅
