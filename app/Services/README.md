# app/Services
Inti logika bisnis. Semua method kritis dipanggil/menjalankan DB::transaction().
- RentalService: ajukan baru/perpanjangan, setujui, tolak, batalkan (kunci slot atomik).
- SkrdService: hitung tarif (dibulatkan rupiah penuh), nomor, terbilang, snapshot (termasuk salinan TTD); batalkan / terbitkan ulang.
- PdfService: render view -> PDF (dompdf).
- PaymentService: mulai QRIS, proses webhook (idempoten, cek nominal), ledger, picu SIPT.
- PermitService: terbitkan SIPT; SIPT lama jadi 'kedaluwarsa' (tidak dihapus).
- NpwrdGenerator, AuditLogger, DomainException (pesan aman untuk pengguna).
- Qris/FakeQrisGateway (dev/test) dan Qris/MidtransQrisGateway (QRIS nyata). Driver lain: implement Contracts\QrisGateway + daftarkan di AppServiceProvider.
