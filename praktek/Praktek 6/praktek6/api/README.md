# API Setup Instructions

## Persiapan

### 1. Install XAMPP
- Download XAMPP dari https://www.apachefriends.org/
- Install dan pastikan Apache dan MySQL berjalan

### 2. Copy Folder API ke htdocs
- Copy folder `api` dari workspace ini ke `C:\xampp\htdocs\`
- Rename folder menjadi `inventaris_api` sehingga struktur: `C:\xampp\htdocs\inventaris_api`

### 3. Buat Database MySQL
- Buka phpMyAdmin di http://localhost/phpmyadmin
- Buat database baru dengan nama `inventaris_app`
- Import file `database.sql` ke database tersebut
  - Pilih database `inventaris_app`
  - Klik Tab "Import"
  - Pilih file `database.sql` dari folder `api`
  - Klik "Go"

### 4. Konfigurasi API PHP
- Buka file `C:\xampp\htdocs\inventaris_api\config.php`
- Update konfigurasi database jika diperlukan:
  ```php
  define('DB_HOST', 'localhost');
  define('DB_USER', 'root');
  define('DB_PASS', ''); // Sesuaikan dengan password MySQL Anda (default: kosong)
  define('DB_NAME', 'inventaris_app');
  ```

### 5. Update URL API di Flutter
- Buka file `lib/services/api_service.dart`
- Update URL sesuai IP lokal Anda:
  ```dart
  static const String baseUrl = 'http://192.168.1.100/inventaris_api';
  ```
  - Untuk emulator Android: gunakan IP lokal Anda (bukan localhost)
  - Untuk device fisik: gunakan IP lokal Anda
  - Untuk web: bisa gunakan `http://localhost/inventaris_api`

### 6. Verifikasi API
- Test setiap endpoint:
  - Login: `POST http://localhost/inventaris_api/login.php`
  - Add User: `POST http://localhost/inventaris_api/add_user.php`
  - Delete User: `POST http://localhost/inventaris_api/delete_user.php`
  - Get Users: `GET http://localhost/inventaris_api/get_users.php`

## Struktur Folder API

```
api/
├── config.php           # Konfigurasi database dan helper functions
├── login.php            # Endpoint login
├── add_user.php         # Endpoint tambah user
├── delete_user.php      # Endpoint hapus user
├── get_users.php        # Endpoint get semua users
└── database.sql         # Script database
```

## Testing API dengan Postman

### Login
```
POST http://localhost/inventaris_api/login.php
Content-Type: application/json

{
    "username": "admin",
    "password": "admin123"
}
```

### Add User
```
POST http://localhost/inventaris_api/add_user.php
Content-Type: application/json

{
    "username": "user_baru",
    "password": "password123"
}
```

### Delete User
```
POST http://localhost/inventaris_api/delete_user.php
Content-Type: application/json

{
    "id": 3
}
```

### Get All Users
```
GET http://localhost/inventaris_api/get_users.php
```

## Default User untuk Testing
- **Username**: admin
- **Password**: admin123

User kedua:
- **Username**: user1
- **Password**: user123

## Troubleshooting

### Error: "Koneksi database gagal"
- Pastikan MySQL sudah running di XAMPP
- Check username dan password di `config.php`
- Pastikan database `inventaris_app` sudah dibuat

### Error: "Connection refused" di Flutter
- Pastikan IP di `api_service.dart` benar
- Pastikan XAMPP dan Apache sedang running
- Coba test URL di browser terlebih dahulu

### Error: CORS (Cross-Origin)
- Header CORS sudah dikonfigurasi di `config.php`
- Jika masih error, pastikan browser/emulator mengizinkan akses

## Fitur yang Tersedia

1. **Login** - Login dengan username dan password
2. **Add User** - Menambah user baru dengan validasi
3. **Delete User** - Menghapus user berdasarkan ID
4. **Get Users** - Mendapatkan daftar semua users

## Security Notes

- Password di-hash menggunakan BCrypt
- Gunakan HTTPS di production
- Validasi input di semua endpoint
- Gunakan parameterized queries (sudah diterapkan)
