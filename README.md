# SIMPASAR
Sistem Informasi Manajemen Pasar — Laravel 13 · MariaDB · Spatie Permission.

```bash
# 1. buat database kosong "simpasar" (utf8mb4), atur DB_* di .env.example
./setup.sh
php artisan serve
```
Akun awal: `superadmin@simpasar.test` (kata sandi = `SEED_PASSWORD`). Mode `local` juga membuat `admin@simpasar.test`
+ Pasar Demo. Admin harus **unggah tanda tangan** sebelum bisa menyetujui permohonan.
Webhook QRIS: `POST /webhook/qris` (header `X-Signature` HMAC-SHA256). Jadwal: `php artisan schedule:work`.

Login: **No. Telp atau Email** + kata sandi. Lupa sandi: `/lupa-sandi` (email; dengan `MAIL_MAILER=log` tautan ada di `storage/logs/laravel.log`).

**QRIS**: `QRIS_DRIVER=fake` (default, ada tombol simulasi di lokal) atau `midtrans` (isi `MIDTRANS_SERVER_KEY`; set Notification URL
di dashboard Midtrans ke `{APP_URL}/webhook/qris`). **PDF**: `/skrd/{id}/pdf` dan `/sipt/{id}/pdf` (dompdf; ekstensi `php-gd` disarankan).
**Test**: butuh MariaDB — buat database kosong `simpasar_test`, lalu `php artisan test` (kredensial dari `.env`).

Lanjutkan pengembangan: baca **memory.md**.
