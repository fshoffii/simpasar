# app/Models
- `BaseModel`: timestamp `dibuat_pada`/`diperbarui_pada`, `$guarded = []`. Semua model (kecuali User) turunannya.
- `User`: Spatie `HasRoles`, password di `kata_sandi`. Role: pedagang|admin|super_admin.
- `SkrdDocument`: IMMUTABLE (hanya `status` boleh berubah, tak bisa dihapus). `LedgerEntry`: append-only.
- Relasi mengikuti tabel 'Kardinalitas' di docs/penjelasan_skema_database_simpasar.md.
- Tambah model baru → turunkan BaseModel + set $table.
