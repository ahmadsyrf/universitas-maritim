# Prompt Frontend — Halaman Publik Portal Universitas Maritim Nusantara
## Tugas 8: Implementasi Blade, Tailwind CSS, dan Alpine.js dari PRD & Desain Stitch

Prompt ini digunakan untuk membangun seluruh halaman publik portal **Universitas Maritim Nusantara (UNIMAR)** berdasarkan `docs/PRD.md`, `AGENTS.md`, dan hasil ekspor desain Google Stitch di folder `design/`.

---

## Prompt Implementasi Frontend

```text
Berdasarkan docs/PRD.md, AGENTS.md, dan referensi desain HTML/PNG hasil ekspor Google Stitch di folder design/ (beranda.html, pelatihan-bahari.html, beranda-mobile.html), bangun seluruh tampilan halaman publik Portal Universitas Maritim Nusantara (UNIMAR) menggunakan Laravel 13 Blade, Tailwind CSS, dan Alpine.js.

Ketentuan Teknis & Visual:
1. Layout Utama (`resources/views/layouts/public.blade.php`):
   - Gunakan font Plus Jakarta Sans (heading) dan Inter (body), serta palet warna maritim sesuai Stitch: Deep Navy (#0A2540), Ocean Blue (#0284C7), Maritime Gold (#F59E0B), dan Slate Surface (#F8FAFC).
   - Ticker pengumuman prioritas (`priority = mendesak/penting`) di atas/bawah navbar.
   - Top Navbar responsif dengan Alpine.js (`x-data="{ mobileMenuOpen: false }"`): menu Beranda, Profil, Program Studi, Pelatihan Bahari, Berita, Pengumuman, Fasilitas, serta tombol Login / Dashboard Admin.
   - Footer Deep Navy dengan informasi kampus pesisir UNIMAR, tautan navigasi cepat, kontak, dan hak cipta.
   - Pastikan tampilan rapi, proporsional, tanpa horizontal overflow pada lebar layar mobile 360px maupun desktop 1366px.

2. Halaman Beranda (`resources/views/public/home.blade.php` - Route `/`):
   - Hero section kemaritiman dengan CTA ke `/pelatihan-bahari` dan `/program-studi`, disertai 4 kartu statistik institusi.
   - Section Sambutan Rektor & Visi-Misi kampus.
   - Section unggulan Modul Khusus: "Pelatihan Bahari & Jadwal Kapal Latih" lengkap dengan strip Info Armada Kapal Latih Aktif, filter tab interaktif Alpine.js, dan kartu `maritime_courses` (badge status, jenis program, nama kapal latih, rute/lokasi, jadwal keberangkatan-kepulangan, indikator kuota peserta, dan tombol detail berbasis slug).
   - Section Program Studi unggulan, Berita & Pengumuman terbaru (2 kolom di desktop, 1 kolom di mobile), serta showcase Fasilitas Kemaritiman.

3. Halaman Modul Khusus (`resources/views/public/maritime-courses/index.blade.php` & `show.blade.php` - Route `/pelatihan-bahari` & `/pelatihan-bahari/{slug}`):
   - Form pencarian kata kunci, filter `course_type` (Pelatihan Bahari, Jadwal Kapal Latih, Sertifikasi) dan filter `status` (Dibuka, Akan Datang, Berlangsung, Selesai).
   - Kartu kegiatan informatif dengan progress bar kuota taruna/peserta, harga/beasiswa, dan paginasi server-side.
   - Halaman detail menampilkan poster/gambar, spesifikasi kapal latih, rute pelayaran, nakhoda/instruktur, jadwal lengkap, deskripsi materi, persyaratan peserta, dan rekomendasi jadwal pelatihan lainnya.

4. Halaman Publik Lainnya:
   - Profil & Visi-Misi (`/profil`)
   - Daftar & Detail Program Studi ber-slug unik (`/program-studi` & `/program-studi/{slug}`) dengan filter jenjang & paginasi
   - Daftar & Detail Berita Kampus ber-slug unik (`/berita` & `/berita/{slug}`) dengan pencarian, filter kategori, & paginasi
   - Daftar & Detail Pengumuman ber-slug unik (`/pengumuman` & `/pengumuman/{slug}`) dengan badge prioritas & paginasi
   - Katalog Fasilitas Kemaritiman (`/fasilitas`) dengan paginasi
```
