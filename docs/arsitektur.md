# Arsitektur

Laravel 11 (MVC klasik, Blade + Alpine.js + Tailwind via Vite), MySQL utf8mb4, auth Breeze (session), test Pest 3.

## Lokasi kode

```
app/
  Enums/          BookingStatus, PaymentStatus, PaymentTransactionStatus,
                  CancellationStatus, EquipmentCondition, PaymentMethod, Role
  Models/         Booking, BookingItem, Equipment, Category, Package(+PackageItem),
                  Article, User, Payment, CancellationRequest, ConditionReport,
                  HandoverChecklist, Setting, ActivityLog
  Services/
    AvailabilityService   stok tersedia = total_stock − qty booking pending/confirmed
                          pada rentang tanggal (lock baris saat transaksi, tanpa SUM+FOR UPDATE)
    PricingService        quote(days, total_price, deposit_total) per unit × hari
    BookingService        create booking + item (transaction, recheck stok),
                          payWithSandbox → payment success + booking confirmed
  Support/
    Activity      Activity::log(action, entity, id, detail) → activity_logs
  Http/Controllers/
    Public/       Home, Catalog, Article, Track (cek reservasi)
    User/         Dashboard, Reservation (form, check, store, payment, show,
                  history, requestCancellation)
    Staff/        Dashboard, Reservation (index, show, confirm, reject,
                  complete + laporan kondisi, approve/reject cancellation)
    Admin/        Dashboard, Category, Equipment, Package, Article, User,
                  ActivityLog, Setting, Export, SystemDashboard
  Http/Middleware EnsureRole (hierarki role), EnsureUserIsActive
  View/Components x-app-layout, x-panel-layout, x-glass-card, x-btn,
                  x-chart-card, x-stat-card, x-badge-status, x-timeline,
                  x-qr-dummy, x-outdoor-icon, dst.
```

## Relasi penting

```
User 1─n Booking ─n BookingItem ─1 Equipment ─1 Category
Booking 1─1 HandoverChecklist (unique booking_id)
Booking 1─n ConditionReport, CancellationRequest, Payment
Package 1─n PackageItem (pivot) ─1 Equipment
ActivityLog n─1 User (actor)
Setting: key/value flat (business_*, cancellation_deadline_days, default_refund_percentage)
```

## Konvensi

- Route param `{booking}` = **kode booking string** (`TK-XXXXXX`), lookup `where('code', ...)`, bukan ID.
- Helper `ownedBooking()` di User\ReservationController membatasi query ke pemilik.
- Filter status di index memakai `BookingStatus::tryFrom($status)` lalu `when($enum, fn ($q, $v) => $q->where('status', $v))` — jangan `when($status && $enum, ...)` karena `&&` di PHP menghasilkan boolean (bug yang pernah terjadi).
- `Setting::get(key, default)` untuk konfigurasi runtime yang bisa diubah Admin.
- Aksi panel yang penting selalu diberi `Activity::log(...)`.

## Status booking

`pending → confirmed → completed`, `pending|confirmed → cancelled` (via tolak / pengajuan pembatalan disetujui). Stok hanya dikurangi oleh pending & confirmed; cancelled/completed melepas stoknya.

## Pembayaran

Sandbox: `POST /user/reservasi/{kode}/bayar` → `BookingService::payWithSandbox` membuat `Payment` success, `payment_status = paid`, booking → confirmed (jika masih pending). Refund pada pembatalan disetujui: `payment_status = refunded` + `refund_amount` dicatat di `cancellation_requests`.
