# AGENTS.md — Panduan Kerja Agen AI
## Proyek: Portal Universitas Maritim Nusantara (Project No. 13)

Dokumen ini menjadi pedoman utama bagi seluruh agen AI (Antigravity IDE, OpenCode, dan asisten pengkodean lainnya) saat membangun, menguji, dan men-deploy portal **Universitas Maritim Nusantara (UNIMAR)**.

---

## 1. Konteks & Acuan Utama
- Seluruh fitur, skema tabel, dan aturan bisnis **wajib mengacu pada** `docs/PRD.md`.
- Desain visual dan tata letak komponen publik mengacu pada hasil ekspor Google Stitch di folder `design/`.
- Modul pembeda utama proyek ini adalah **Pelatihan Bahari dan Jadwal Kapal Latih** dengan tabel utama `maritime_courses`.

## 2. Tech Stack Wajib
- **Backend**: Laravel 13 (PHP 8.4+)
- **Templating & UI**: Blade Component/Layout, Tailwind CSS (via Vite), dan Alpine.js untuk interaksi antarmuka ringan (drawer navigasi mobile, dropdown, modal konfirmasi, filter tab).
- **Database**:
  - Development lokal menggunakan **MySQL**.
  - Produksi menggunakan **PostgreSQL (Supabase)** dengan Data API dinonaktifkan.
  - Jangan menulis sintaks SQL mentah yang hanya jalan di MySQL (mis. `ENUM` spesifik engine atau `YEAR()` mentah); gunakan tipe kolom standar Eloquent/Query Builder Laravel agar 100% kompatibel di MySQL, SQLite (testing), dan PostgreSQL.
- **Storage**: Gunakan abstraksi `Storage::disk(...)` Laravel sehingga dapat memakai disk `public` saat lokal/testing dan disk Supabase Storage (`s3` / custom Supabase Storage adapter) di produksi tanpa mengubah logika bisnis controller.
- **Deployment**: Vercel (`api/index.php` + `vercel.json` untuk serverless PHP runtime & aset statis Vite).

## 3. Aturan Arsitektur & Standar Kode
1. **Struktur Controller**:
   - Pisahkan controller publik (`App\Http\Controllers\PublicController` / per modul) dan controller admin (`App\Http\Controllers\Admin\*`).
2. **Validasi & Keamanan**:
   - Selalu lakukan validasi di sisi server (`FormRequest` atau `$request->validate()`).
   - Gunakan proteksi CSRF (`@csrf`) pada seluruh form `POST`, `PUT`, `PATCH`, dan `DELETE`.
   - Jangan pernah menaruh kredensial rahasia, `.env`, password database, atau service role key di dalam kode atau commit Git.
3. **Otorisasi Role (`admin` vs `editor`)**:
   - Gunakan middleware khusus role (mis. `EnsureUserHasRole` dengan alias `role`).
   - `admin`: mengakses seluruh menu admin termasuk `/admin/users`, `/admin/study-programs`, dan `/admin/facilities`.
   - `editor`: hanya mengakses `/admin/dashboard`, `/admin/maritime-courses`, `/admin/posts`, dan `/admin/announcements`. Akses `editor` ke `/admin/users*` wajib menghasilkan respons HTTP `403 Forbidden`.
4. **Slug Unik & Paginasi**:
   - Konten publik (`maritime_courses`, `posts`, `announcements`, `study_programs`, `facilities`) wajib menggunakan `slug` unik pada route detail.
   - Setiap halaman daftar konten publik maupun tabel admin wajib menggunakan `paginate()`.

## 4. Pedoman UI/UX & Responsivitas
- Palet warna utama bertema maritim akademik:
  - **Deep Navy**: `#0A2540` / `#0F172A` (wibawa institusi & samudra dalam)
  - **Ocean Teal / Cyan**: `#0284C7` / `#0D9488` (aksen bahari modern)
  - **Warm Gold / Amber**: `#D97706` / `#F59E0B` (aksen lencana kepelautan & CTA penting)
  - **Neutral Surface**: `#F8FAFC` dan putih bersih `#FFFFFF` dengan kontras teks tinggi.
- Pastikan tampilan bebas terpotong atau *horizontal scroll* pada lebar layar **`360 px` (mobile)** dan **`1366 px` (desktop)**.

## 5. Pengujian Wajib (`php artisan test`)
- Setiap perubahan backend wajib diverifikasi dengan `php artisan test`.
- Pertahankan minimal **5 Feature Test** yang mencakup:
  1. Halaman beranda dan halaman publik modul khusus `/pelatihan-bahari` dapat diakses (`200 OK`) dan menampilkan data `maritime_courses`.
  2. Halaman detail pelatihan bahari berbasis `slug` unik berfungsi dengan benar.
  3. Pengguna dengan role `editor` **ditolak (`403 Forbidden`)** ketika mengakses manajemen pengguna (`/admin/users`).
  4. Pengguna berwenang (`admin` / `editor`) dapat menambah & memperbarui data `maritime_courses` beserta pembuatan `slug` unik.
  5. Validasi server menolak input `maritime_courses` yang tidak valid (mis. judul kosong atau tanggal selesai mendahului tanggal mulai).
