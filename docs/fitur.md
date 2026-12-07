# Fitur per Peran

Tiga peran dengan hierarki `User < Staff < Admin` (enum `App\Enums\Role`, method `hasAtLeast`). Middleware `role:staff|admin` menerima role tersebut ke atas (mis. `role:staff` juga mengizinkan Admin).

## Publik (tanpa login)

- **Beranda** — hero, kategori unggulan, artikel terbaru.
- **Katalog** (`/katalog`) — filter kategori + tanggal sewa; stok dihitung ulang per rentang oleh `AvailabilityService` (hanya booking pending/confirmed yang mengurangi stok).
- **Artikel** — daftar & detail.
- **Cek Reservasi** (`/cek-reservasi`) — lacak status booking lewat kode `TK-XXXXXX` (case-insensitive, di-trim). Di-throttle 20 req/menit.

## User

- **Reservasi** — mode paket atau alat satuan; validasi stok + harga dihitung `PricingService` (deposit terpisah dari total sewa).
- **Pembayaran sandbox** — `payWithSandbox` menandai booking lunas + mencatat `Payment` success.
- **Detail reservasi** — kartu pengambilan + QR dummy (hanya status confirmed/completed), timeline status, ringkasan biaya.
- **Pengajuan pembatalan** — tersedia untuk pending/confirmed, maksimal H-`cancellation_deadline_days` sebelum tanggal mulai (setting sistem), alasan minimal 10 karakter. Satu pengajuan pending per booking.
- **Riwayat** (`/user/riwayat`) — daftar milik sendiri + filter status.
- **Profil** — ubah data, password, hapus akun.

## Staff

- **Dashboard** — stat hari ini (mulai sewa, menunggu, ambil/kembali), grafik booking 7 hari, antrean konfirmasi.
- **Manajemen reservasi** — cari by kode/nama, filter status; aksi:
  - **Konfirmasi** booking pending → otomatis membuat checklist serah terima.
  - **Tolak** booking pending (ditolak otomatis jika sudah lunas).
  - **Setujui/Tolak pengajuan pembatalan** — saat disetujui, booking menjadi cancelled; booking lunas mendapat refund `default_refund_percentage`% dari total dan `payment_status` menjadi refunded.
  - **Selesai + laporan kondisi** — form per alat: kondisi (baik/rusak/hilang), jumlah terdampak, biaya ganti (otomatis terisi `replacement_cost`), catatan. Membuat `ConditionReport` per item, menandai checklist terpikir, status completed.

## Admin

- **Dashboard** — total pengguna, staf aktif, booking, pendapatan + grafik pendapatan harian + distribusi role.
- **CRUD** kategori, alat, paket (dengan isi alat + qty), artikel (publish/unpublish).
- **Manajemen akun** — cari/filter role, nonaktifkan akun (tidak bisa menonaktifkan diri sendiri), ubah role (tidak bisa mengubah diri sendiri).

## Sistem (Admin)

- **Dashboard sistem** (`/admin/sistem`) — statistik akun/booking/pendapatan/log, doughnut peran, grafik booking 7 hari, log terbaru.
- **Log Aktivitas** — semua aksi panel (CRUD, aksi booking, pengaturan, ekspor) tercatat via `App\Support\Activity` dengan actor, role, IP.
- **Pengaturan** (`/admin/pengaturan`) — info usaha, jam operasional, batas pembatalan (hari), refund default (%). Dipakai oleh alur pembatalan user/staff.
- **Ekspor CSV** (`/admin/ekspor`) — unduh semua reservasi atau pengguna; setiap unduhan tercatat di log.

## Alur pembatalan ringkas

1. User mengajukan alasan → `cancellation_requests` status pending (ditolak sistem jika lewat batas H-n).
2. Staff melihat kartu pengajuan di detail booking → Setujui (refund dihitung dari setting) atau Tolak (wajib catatan).
3. Saat disetujui: booking → cancelled, request → approved + `refund_amount`, payment → refunded (jika lunas).
