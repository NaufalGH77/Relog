# Navbar Component - Dokumentasi

## Struktur File
```
components/
├── navbar_user.php      # Navbar untuk halaman customer/user
├── navbar_admin.php     # Navbar untuk halaman admin
└── navbar.css          # CSS styling untuk navbar
```

## Penggunaan

### Untuk Halaman User (Customer)

**Di bagian `<head>` HTML, tambahkan:**
```html
<link rel="stylesheet" href="components/navbar.css">
```

**Di bagian awal `<body>`, ganti navbar lama dengan:**
```php
<?php include 'components/navbar_user.php'; ?>
```

**Contoh lengkap:**
```html
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="components/navbar.css">
</head>
<body>
    <?php include 'components/navbar_user.php'; ?>
    
    <!-- Konten halaman di sini -->
    
    <footer>
        <!-- Footer content -->
    </footer>
</body>
</html>
```

### Untuk Halaman Admin

**Di bagian `<head>` HTML, tambahkan:**
```html
<link rel="stylesheet" href="components/navbar.css">
```

**Di bagian awal `<body>`, ganti navbar lama dengan:**
```php
<?php include 'components/navbar_admin.php'; ?>
```

## Fitur Navbar

### 1. **Otomatis Mendeteksi Halaman Aktif**
- Navbar secara otomatis menandai link mana yang sedang aktif
- Menggunakan highlight kuning (#ffdb59) untuk link aktif

### 2. **Responsive Design**
- Navbar responsive di mobile devices
- Menggunakan Bootstrap collapse feature

### 3. **Styling Konsisten**
- Warna background: #240750 (ungu tua)
- Hover color: #ffdb59 (kuning)
- Font weight: bold untuk menu items

### 4. **Logo Interaktif**
- Logo memiliki hover effect yang meningkat sedikit

## Halaman yang Perlu Update

### Halaman User (Customer):
- [x] homepage.php
- [ ] browsingbarangpage.php
- [ ] aboutuspage.php
- [ ] loginpage.php
- [ ] historypage.php
- [ ] profilepage.php
- [ ] pemesananpage.php
- [ ] pembayaranpage.php

### Halaman Admin:
- [ ] adminproduk.php
- [ ] adminkonfirm.php
- [ ] regisadmin.php

## Catatan Penting

1. **Path File**: Jika memasukkan navbar dari folder berbeda, sesuaikan path untuk CSS dan aset lainnya
2. **Session**: Navbar tidak perlu session khusus, hanya deteksi halaman aktif saja
3. **Bootstrap**: Pastikan Bootstrap 5.3.0 sudah di-include di halaman
4. **CSS Override**: CSS navbar.css bisa di-combine dengan CSS halaman lain untuk optimasi

## Keuntungan Menggunakan Component

1. **DRY Principle** - Don't Repeat Yourself
2. **Maintainability** - Ubah sekali, berlaku di semua halaman
3. **Konsistensi** - Semua halaman menggunakan navbar yang sama
4. **Mudah Update** - Jika ada perubahan, hanya perlu update file components
