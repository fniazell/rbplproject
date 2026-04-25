
# rbplproject

# SISTEM LOGISTIK EKSPOR/IMPOR
## Panduan Instalasi

### Prasyarat
- PHP 7.4+ 
- MySQL 5.7+ / MariaDB
- Web Server (Apache/Nginx) atau PHP built-in server
- Ekstensi PHP: mysqli, session, fileinfo

---

### Langkah Instalasi

**1. Letakkan folder project**
```
Copy folder "logistik" ke document root web server Anda:
- XAMPP: C:/xampp/htdocs/logistik
- WAMP:  C:/wamp/www/logistik
- Linux: /var/www/html/logistik
```

**2. Import database**
```sql
Buka phpMyAdmin atau jalankan di terminal:
mysql -u root -p < sql/database.sql
```

**3. Konfigurasi database**
Edit file `includes/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');      // Username MySQL Anda
define('DB_PASS', '');          // Password MySQL Anda  
define('DB_NAME', 'logistik_db');
define('BASE_URL', 'http://localhost/logistik');
```

**4. Atur permission folder uploads**
```bash
chmod 755 uploads/
# atau di Windows: pastikan folder "uploads" bisa ditulis
```

**5. Akses aplikasi**
Buka browser: `http://localhost/logistik`

---

### Akun Demo

| Role       | Email               | Password    |
|------------|---------------------|-------------|
| Customer   | customer@demo.com   | demo123 |
| Customer 2 | customer2@demo.com  | demo123 |
| Forwarder  | forwarder@demo.com  | demo123 |
| Pelayaran  | pelayaran@demo.com  | demo123 |
| Bea Cukai  | beacukai@demo.com   | demo123 |
| Gudang     | gudang@demo.com     | demo123 |
| JICT       | jict@demo.com       | demo123 |
| Vendor     | vendor@demo.com     | demo123 |

---

### Struktur File

```
logistik/
├── index.php                  # Halaman Login
├── logout.php                 # Logout
│
├── dashboard_customer.php     # Dashboard Customer
├── customer_upload.php        # Upload Dokumen
├── customer_clearance.php     # Status Clearance
├── customer_tracking.php      # Tracking Status
│
├── dashboard_forwarder.php    # Dashboard Forwarder
├── forwarder_verifikasi.php   # Verifikasi Dokumen
├── forwarder_manifest.php     # Submit Manifest
├── forwarder_pengiriman.php   # Manajemen Pengiriman
│
├── dashboard_pelayaran.php    # Dashboard Pelayaran
├── pelayaran_bl.php           # Penerbitan Bill of Lading
├── pelayaran_manifest.php     # Daftar Manifest
│
├── dashboard_beacukai.php     # Dashboard Bea Cukai
├── beacukai_approval.php      # Approval / Hold
│
├── dashboard_gudang.php       # Dashboard Gudang
├── gudang_pemeriksaan.php     # Pemeriksaan Fisik
│
├── dashboard_jict.php         # Dashboard JICT
├── jict_pemeriksaan.php       # Pemeriksaan & Muat Kapal
│
├── dashboard_vendor.php       # Dashboard Vendor
├── vendor_manifest.php        # Submit Manifest Vendor
│
├── includes/
│   ├── config.php             # Konfigurasi DB & Session
│   ├── header.php             # Nav menu definitions
│   └── sidebar.php            # Sidebar component
│
├── css/
│   └── style.css              # Stylesheet utama
│
├── js/
│   └── main.js                # JavaScript utama
│
├── sql/
│   └── database.sql           # Schema + Data awal
│
└── uploads/                   # Folder penyimpanan file
```

---

### Alur Proses Sistem

1. **Customer** → Upload dokumen ekspor/impor
2. **Forwarder** → Verifikasi dokumen, ajukan ke Bea Cukai
3. **Bea Cukai** → Approval / Hold pengajuan PEB/PIB
4. **Forwarder** → Submit manifest & data kontainer ke Pelayaran
5. **Pelayaran** → Terbitkan Bill of Lading Final
6. **Gudang/JICT** → Konfirmasi pemeriksaan fisik & muat kapal
7. **Customer** → Tracking status real-time sepanjang proses

---

### Teknologi
- **Backend**: PHP (Native, tanpa framework)
- **Database**: MySQL dengan MySQLi
- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **Font**: Google Fonts (Space Mono + DM Sans)
- **File Upload**: Native PHP file handling

