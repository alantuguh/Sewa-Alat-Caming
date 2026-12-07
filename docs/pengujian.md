# Pengujian

Framework: **Pest 3** (PHPUnit under the hood). Database test: `tendaku_test` (lihat `phpunit.xml`), `RefreshDatabase` per file test.

## Menjalankan

```bash
# semua test (butuh MySQL menyala)
php artisan test

# satu file / satu test
php artisan test --filter=CancellationAndConditionTest
php artisan test --filter="staff approving cancellation"
```

## Struktur test

```
tests/Feature/
  AccountRulesTest.php           role register selalu user, akun nonaktif
  AdminCrudTest.php              CRUD kategori/alat/paket/artikel, akun, log
  CancellationAndConditionTest.php  pengajuan→setujui/tolak, refund, laporan kondisi
  DashboardTest.php             konten dashboard 4 peran (stat + grafik)
  ProfileTest.php               profil (dari Breeze)
  ReservationFlowTest.php       booking, stok, pembayaran, paket, validasi tanggal
  ReservationTrackTest.php      cek reservasi publik, riwayat, detail user/staff
  RoleAccessTest.php            pembatasan area per role
  AdminSystemTest.php            pengaturan, ekspor CSV, log (admin)
tests/Unit/
  AvailabilityServiceTest.php   perhitungan stok
  PricingServiceTest.php        kalkulasi harga/deposit
```

## Konvensi & jebakan yang sudah diketahui

- **Helper global antar file harus unik** (Pest memuat semua file dalam satu proses): `newActiveUser`, `trackUser`, `cancelStaff`, `systemAdmin`, `adminActor`, dst. Jangan mendefinisikan fungsi dengan nama sama di dua file.
- **Seeder tidak jalan di test.** Jika butuh `Setting` (mis. `default_refund_percentage`), isi manual di `beforeEach` via `Setting::set(...)` — lihat `CancellationAndConditionTest`.
- **Factory `Category` tidak ada** — buat `Category::query()->create([...])` lalu `Equipment::query()->create([...])`, atau pakai helper `catalogEquipment()` / `cancelBooking()`.
- `refreshDatabase` + MySQL XAMPP harus menyala; kalau gagal connect, start MySQL dulu.

## Menambah test baru

1. Pilih file Feature yang relevan (atau buat baru dengan `uses(RefreshDatabase::class)` unik).
2. Buat data minimal lewat factory/create, act sebagai actor yang benar, assert response + `assertDatabaseHas`.
3. Jalankan file itu dulu, baru full `php artisan test`.
4. Sebelum selesai: `vendor\bin\pint` (style) dan `php artisan test`.
