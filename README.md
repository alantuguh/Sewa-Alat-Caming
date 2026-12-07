# TendaKu — Aplikasi Manajemen Reservasi Persewaan Alat Camping

Laravel 11 + Blade + Tailwind CSS + Alpine.js, MySQL (XAMPP/MariaDB). Tiga peran: User (Pengguna), Staff, Admin.

## Status Pengembangan

- [x] **Fase 1** — Setup, migration, model + relasi, seeder + dump SQL
- [x] **Fase 2** — Auth (Breeze), Role Enum + middleware hierarki, layout per role
- [x] **Fase 3** — Katalog, reservasi, AvailabilityService/PricingService, pembayaran dummy
- [x] **Fase 4** — Cek reservasi, kartu pengambilan + QR, profil, riwayat
- [x] Fase 5 — Pembatalan, laporan kondisi alat
- [x] Fase 6 — Dashboard staff/admin + grafik
- [x] Fase 7 — CRUD konten + manajemen akun (aturan pengaman) + log aktivitas
- [x] Fase 8 — Fitur sistem admin (dashboard sistem, pengaturan, ekspor CSV)
- [x] Fase 9 — Polishing responsif, testing, dokumentasi, deploy

## Persyaratan

- XAMPP dengan **PHP 8.2+** (cek dengan `php -v`) — jika XAMPP masih di bawah 8.2, upgrade XAMPP ke versi terbaru
- Composer 2 (`composer -V`)
- Node.js LTS (hanya untuk build Tailwind/Vite) — `node -v`
- Apache + MySQL dari XAMPP Control Panel menyala

Jika perintah `php` di terminal bukan milik XAMPP, tambahkan `C:\xampp\php` ke PATH (Edit environment variables → Path → New → `C:\xampp\php`) lalu buka ulang terminal. Cek dengan `php -v` dan `php -m | findstr "/mbstring pdo_mysql gd"` — semua ekstensi wajib: mbstring, openssl, pdo_mysql, fileinfo, gd, zip.

## Instalasi Cepat (XAMPP)

1. Start **Apache** dan **MySQL** di XAMPP Control Panel.
2. Buat database `tendaku_db` (utf8mb4_unicode_ci) lewat http://localhost/phpmyadmin — atau biarkan `migrate` membuat tabelnya dan buat database manual dulu.
3. Padukan ekstensi di `C:\xampp\php\php.ini` (hapus `;` di depan `extension=...`): mbstring, openssl, pdo_mysql, fileinfo, gd, zip → restart Apache → verifikasi `php -m`.
4. Jalankan:

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Aplikasi di http://localhost:8000

`.env` database yang dipakai:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tendaku_db
DB_USERNAME=root
DB_PASSWORD=
APP_URL=http://localhost:8000
```

### Alternatif: impor SQL via phpMyAdmin

`/database/tendaku_db.sql` memuat struktur + data seed. Buat database `tendaku_db` di phpMyAdmin, lalu tab **Import** → pilih file tersebut. Jika file terlalu besar untuk batas upload, naikkan di `php.ini` XAMPP: `upload_max_filesize` dan `post_max_size` (mis. `64M`) lalu restart Apache.

### Port 8000 bentrok

`php artisan serve --port=8001` dan ubah `APP_URL` di `.env`.

## Opsi Virtual Host (tendaku.test)

Jalankan project dari `htdocs` XAMPP:

1. Pindahkan/copy project ke `C:\xampp\htdocs\tendaku` (atau buat alias).
2. Edit `C:\xampp\apache\conf\extra\httpd-vhosts.conf`, tambahkan:

```apache
<VirtualHost *:80>
    DocumentRoot "C:/xampp/htdocs/tendaku/public"
    ServerName tendaku.test
    <Directory "C:/xampp/htdocs/tendaku/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

3. Edit `C:\Windows\System32\drivers\etc\hosts` (sebagai admin): `127.0.0.1 tendaku.test`
4. Restart Apache. Ubah `APP_URL=http://tendaku.test`.

## Akun Demo (password terpisah dari hash bcrypt)

| Peran | Email | Password |
|---|---|---|
| Admin | admin@demo.test | Admin#2026 |
| Staff | staff@demo.test | Staff#2026 |
| User | user@demo.test | User#2026 |

> Ganti password akun demo sebelum dipakai di luar keperluan penilaian/di lingkungan publik.

## Troubleshooting

- **MySQL tidak start di XAMPP** — biasanya port 3306 dipakai MySQL lain (service `MySQL80`). Cek: `netstat -ano | findstr :3306`, matikan service lain atau jalankan MySQL XAMPP dari Control Panel.
- **Apache tidak start** — port 80/443 dipakai Skype/IIS/VMware. Ubah `Listen 80` di `httpd.conf`, atau hentikan aplikasi pemakai port.
- **`Access denied for user 'root'@'localhost'`** — credential DB di `.env` tidak cocok dengan MySQL XAMPP (default: user `root`, password kosong).
- **`Unknown database 'tendaku_db'`** — buat database dulu di phpMyAdmin (nama harus persis `tendaku_db`).
- **`Unknown collation 'utf8mb4_0900_ai_ci'`** — XAMPP memakai MariaDB; project ini sudah dikonfigurasi memakai `utf8mb4_unicode_ci` (lihat `config/database.php`).
- **Error ekstensi PHP saat `composer install`/`artisan`** — aktifkan ekstensi yang diminta di `php.ini`, restart, cek `php -m`.
- **Permission error pada `storage/`** — pastikan semua seluruh folder project tidak di-tandai read-only dan jalankan terminal sebagai user biasa (bukan perlu admin).

## Struktur Praktis

- `database/tendaku_db.sql` — dump struktur + data seed (alternatif `migrate --seed`)
- `docs/` — dokumentasi lengkap: [fitur](docs/fitur.md), [arsitektur](docs/arsitektur.md), [pengujian](docs/pengujian.md), [deploy](docs/deploy.md), screenshot di `docs/screenshots/`
- Model: `app/Models`, Enum: `app/Enums`, Seeder: `database/seeders`

## Pengujian & Kualitas

```bash
php artisan test        # 99 test Pest (Feature + Unit), butuh MySQL menyala
vendor\bin\pint         # style Laravel (Pint) — jalankan sebelum commit
npm run build           # build aset Tailwind/Vite
```
