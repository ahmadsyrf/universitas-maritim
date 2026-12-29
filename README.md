# Portal Resmi Universitas Maritim Nusantara (UNIMAR)
### Project UAS Praktik Web — Project No. 13 (Universitas Maritim)

- **Nama Mahasiswa**: Ahmad Syarif
- **NIM**: C030325147
- **Kelas**: TI3e-Axioo
- **Program Studi**: D3 Teknik Informatika — Politeknik Negeri Banjarmasin
- **Modul Khusus**: Pelatihan Bahari dan Jadwal Kapal Latih (`maritime_courses`)
- **URL Produksi (Vercel)**: https://universitas-maritim-tau.vercel.app
- **Repositori GitHub**: https://github.com/ahmadsyrf/universitas-maritim
- **Video Simulasi Demo (YouTube)**: https://youtu.be/VDErnIIa04E

---

## Ringkasan Proyek
Aplikasi portal perguruan tinggi **Universitas Maritim Nusantara (UNIMAR)** yang dibangun dari penyusunan PRD, desain UI di Google Stitch (MCP Antigravity IDE), pengembangan Full-Stack **Laravel 13 + Blade + Tailwind CSS + Alpine.js**, migrasi database ke **PostgreSQL & Supabase Storage**, hingga deployment kontainer FrankenPHP di **Vercel**.

## Fitur Utama
1. **Portal Publik Responsif (`360px` Mobile & `1366px` Desktop)**:
   - Beranda (Hero kemaritiman, ticker pengumuman prioritas, statistik, sambutan rektor, visi-misi, modul unggulan Pelatihan Bahari & Jadwal Kapal Latih, program studi, berita, pengumuman, fasilitas, footer).
   - Katalog & Detail **Pelatihan Bahari dan Jadwal Kapal Latih** (`/pelatihan-bahari` & `/pelatihan-bahari/{slug}`) dengan pencarian, filter jenis & status, indikator kuota, dan paginasi.
   - Profil & Visi-Misi (`/profil`), Program Studi (`/program-studi`), Berita (`/berita`), Pengumuman (`/pengumuman`), dan Fasilitas (`/fasilitas`).
2. **CMS Pengelola Berbasis 2 Role (`admin` & `editor`)**:
   - **`admin`**: Akses penuh ke seluruh modul CRUD termasuk Program Studi, Fasilitas, dan Manajemen Pengguna (`/admin/users`).
   - **`editor`**: Mengelola konten operasional (`maritime_courses`, `posts`, `announcements`), serta **ditolak (`403 Forbidden`)** pada Manajemen Pengguna (`/admin/users`).
3. **Keamanan & Pengujian**:
   - Validasi server pada seluruh form, generator `slug` unik otomatis, paginasi di setiap daftar data, serta **9 Pengujian Otomatis (`php artisan test`)** lulus 100%.
   - Row-Level Security (RLS) aktif dan Supabase Data API dinonaktifkan untuk akses publik langsung.

## Struktur Dokumentasi & Desain
- `AGENTS.md` — Pedoman arsitektur & aturan agen AI
- `docs/PRD.md` — Product Requirements Document
- `docs/prompt-desain.md` — Prompt desain UI Google Stitch & revisi
- `docs/revisi-stitch.md` — Riwayat revisi desain Stitch
- `docs/prompt-frontend.md` — Prompt implementasi halaman publik
- `docs/prompt-backend.md` — Prompt implementasi backend, role, CRUD, & pengujian
- `docs/screenshots/` — Tangkapan layar bukti pengerjaan Tahap 1 s.d. 12
- `design/` — Hasil ekspor HTML & PNG dari Google Stitch via MCP

## Menjalankan Secara Lokal
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install && npm run build
php artisan serve
```

## Menjalankan Pengujian Otomatis
```bash
php artisan test
```
