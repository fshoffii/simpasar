# app/Http/Controllers
- Auth/: login, registrasi pedagang (upload KTP ke disk private), logout.
- Pedagang/: RentalController (lapak, ajukan, perpanjang, batal, SIPT), LaporanController (laporan fasilitas).
- Admin/: MerchantController (verifikasi KTP, ajukan hapus akun), RequestController (setujui/tolak), SlotController
  (zona/lapak), ReportController, SignatureController. Semua dibatasi ke id_pasar admin.
- Super/: Market, AdminUser, Tariff, Ledger, Deletion, Audit.
- Root: DashboardController, SkrdController (lihat/bayar/simulasi), FileController (berkas private + otorisasi),
  QrisWebhookController (HMAC + idempoten).
Pola: `jalankan(fn, pesan)` di Controller dasar menangkap DomainException.
