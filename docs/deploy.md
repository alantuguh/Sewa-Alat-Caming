# Deploy

Checklist rilis TendaKu ke server produksi (Linux/shared hosting dengan PHP 8.2+ dan MySQL/MariaDB).

## 1. Siapkan kode

```bash
git clone <repo> tendaku && cd tendaku
composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate
```

## 2. Konfigurasi `.env`

Wajib diubah untuk produksi:

```
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-anda.test

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tendaku_db
DB_USERNAME=<user>
DB_PASSWORD=<password>

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
MAIL_MAILER=smtp          # sesuaikan; default log hanya untuk dev
```

Buat database `tendaku_db` (utf8mb4) terlebih dahulu.

## 3. Migrasi + data awal

```bash
php artisan migrate --seed     # atau impor database/tendaku_db.sql via phpMyAdmin
php artisan storage:link
```

> **Penting:** setelah seeder, **ganti semua password akun demo** (tabel `users`) atau hapus akun demo sepenuhnya sebelum situs dibuka publik.

## 4. Aset front-end

```bash
npm ci
npm run build                  # hasil di public/build
```

## 5. Optimasi & permission

```bash
php artisan optimize           # config + route + view cache
php artisan queue:cache        # bila memakai queue worker
chown -R www-data:www-data storage bootstrap/cache
chmod -R ug+rwx storage bootstrap/cache
```

## 6. Web server

Arahkan document root ke `public/`. Contoh nginx:

```nginx
server {
    server_name domainanda.test;
    root /var/www/tendaku/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
    }
}
```

Untuk Apache shared hosting: pastikan `.htaccess` di `public/` aktif (`AllowOverride All`).

## 7. Setelah rilis

| Perintah | Kapan |
|---|---|
| `php artisan migrate` | ada migration baru |
| `npm run build` | ada perubahan CSS/JS/Blade |
| `php artisan optimize:clear` lalu `php artisan optimize` | rollback cache / perubahan config |
| `php artisan test` | sebelum dan sesudah rilis (butu DB test `tendaku_test`) |

## Troubleshooting rilis

- **500 tanpa pesan** — `storage/logs/laravel.log`; hampir selalu permission `storage/` atau `APP_KEY` kosong.
- **Halaman polos / CSS hilang** — `npm run build` belum jalan atau `APP_URL` salah sehingga aset Vite gagal dimuat.
- **CSRF 419** — session/cache driver tidak jalan; pastikan tabel `sessions`/`cache` termigrasi.
- **Stok salah hitung** — pastikan hanya satu DB yang dipakai bersamaan; cek stok memakai lock baris (tanpa agregat `FOR UPDATE`, kompatibel MySQL & PostgreSQL).
