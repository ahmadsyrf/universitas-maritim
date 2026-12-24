# Product Requirements Document (PRD)
## Portal Resmi Universitas Maritim Nusantara (UNIMAR)

- **Nomor Project**: 13 — Universitas Maritim
- **Modul Khusus**: Pelatihan Bahari dan Jadwal Kapal Latih (`maritime_courses`)
- **Penyusun**: Ahmad Syarif (NIM: C030325147 | Kelas: TI3e-Axioo)
- **Mata Kuliah**: Praktik Web (UAS Berbasis Project)

---

## 1. Latar Belakang & Tujuan
**Universitas Maritim Nusantara (UNIMAR)** adalah perguruan tinggi kemaritiman yang berfokus pada pendidikan kepelautan, teknik perkapalan, logistik pelabuhan, dan sains kelautan. Portal web resmi ini dibangun sebagai pusat informasi publik bagi calon mahasiswa, taruna, dosen, mitra pelayaran, dan masyarakat umum, sekaligus menyediakan sistem manajemen konten (CMS) terintegrasi untuk mengelola informasi akademik serta **Pelatihan Bahari dan Jadwal Kapal Latih**.

### Tujuan Produk
1. Menyajikan profil institusi, visi-misi, sambutan rektor, program studi, fasilitas kemaritiman, berita, dan pengumuman secara profesional dan responsif.
2. Menyediakan katalog publik dan sistem pencarian/filter untuk **Pelatihan Bahari & Jadwal Kapal Latih** secara transparan (nama kapal latih, rute pelayaran, jadwal, kuota, dan status pendaftaran).
3. Menyediakan panel admin berbasis hak akses (*Role-Based Access Control*) untuk `admin` dan `editor` dengan validasi server yang ketat.

---

## 2. Arsitektur & Tech Stack
- **Framework Backend**: Laravel 13 (PHP 8.4+)
- **Frontend**: Laravel Blade, Tailwind CSS, Alpine.js
- **Database Lokal (Development)**: MySQL
- **Database Produksi (Online)**: PostgreSQL pada Supabase (dengan Supabase Data API dinonaktifkan demi keamanan akses langsung)
- **Penyimpanan Media (Online)**: Supabase Storage (untuk unggahan foto berita, fasilitas, prodi, dan poster pelatihan/kapal latih)
- **Platform Deployment**: Vercel

---

## 3. Fitur Halaman Publik
Seluruh halaman publik dapat diakses tanpa autentikasi dan wajib tampil rapi pada layar mobile (`360 px`) maupun desktop (`1366 px`).

1. **Beranda (`/`)**
   - **Hero Section**: Headline bertema kampus kemaritiman modern, tombol CTA menuju *Pelatihan Bahari & Jadwal Kapal Latih* serta *Program Studi*, dan ringkasan statistik kampus (jumlah prodi, armada kapal latih, alumni pelaut, mitra pelayaran).
   - **Sambutan Rektor**: Foto rektor, nama & gelar, serta pesan strategis kemaritiman.
   - **Visi & Misi**: Visi menjadi universitas maritim berkelas dunia beserta butir misi pendidikan, riset kelautan, dan pengabdian pesisir.
   - **Modul Khusus Unggulan (`maritime_courses`)**: Cuplikan jadwal pelayaran kapal latih & pelatihan bahari terdekat lengkap dengan status pendaftaran.
   - **Program Studi**: Kartu ringkasan program studi unggulan.
   - **Berita & Pengumuman Terbaru**: Tiga berita terbaru dan daftar pengumuman aktif berprioritas.
   - **Fasilitas Kemaritiman**: Sorotan fasilitas utama (Simulator Anjungan, Kapal Latih, Dermaga Pendidikan, Lab Oseanografi).
   - **Footer**: Identitas kampus, alamat kampus pesisir, kontak resmi, navigasi cepat, dan hak cipta.

2. **Profil & Visi-Misi (`/profil`)**
   - Sejarah singkat Universitas Maritim Nusantara, sambutan lengkap rektor, visi, misi, dan nilai dasar taruna bahari.

3. **Program Studi (`/program-studi` & `/program-studi/{slug}`)**
   - Daftar program studi dengan filter jenjang (`D3`, `D4`, `S1`) dan paginasi.
   - Halaman detail berdasarkan `slug` unik yang memuat akreditasi, ketua prodi, deskripsi kurikulum, dan prospek karier maritim.

4. **Modul Khusus — Pelatihan Bahari & Jadwal Kapal Latih (`/pelatihan-bahari` & `/pelatihan-bahari/{slug}`)**
   - Pencarian kata kunci (judul pelatihan, nama kapal, rute).
   - Filter berdasarkan jenis program (`pelatihan_bahari`, `kapal_latih`, `sertifikasi`) dan status (`open`, `upcoming`, `ongoing`, `completed`).
   - Paginasi server-side (6 atau 9 item per halaman).
   - Halaman detail (`/pelatihan-bahari/{slug}`) menampilkan: nama pelatihan/pelayaran, jenis kegiatan, nama kapal latih (mis. *KN Nusantara Jaya*), rute pelayaran atau lokasi latihan, nakhoda/instruktur, tanggal mulai & selesai, kuota peserta, biaya, persyaratan peserta, dan foto/poster.

5. **Berita Kampus (`/berita` & `/berita/{slug}`)**
   - Daftar berita yang telah dipublikasikan dengan fitur pencarian, filter kategori, dan paginasi.
   - Halaman baca berita lengkap dengan `slug` unik dan rekomendasi berita terkait.

6. **Pengumuman (`/pengumuman` & `/pengumuman/{slug}`)**
   - Daftar pengumuman aktif lengkap dengan penanda prioritas (`normal`, `penting`, `mendesak`), paginasi, dan halaman detail ber-`slug` unik.

7. **Fasilitas Kampus (`/fasilitas`)**
   - Daftar fasilitas pendidikan dan laboratorium kemaritiman beserta lokasi, kapasitas, foto, dan deskripsi fungsi.

---

## 4. Fitur Panel Admin & Hak Akses (Role)

### Autentikasi
- Halaman login khusus pengelola (`/login`), proteksi sesi, dan tombol logout (`POST /logout`).
- Middleware otorisasi role (`role:admin` dan `role:admin,editor`) yang mengembalikan HTTP `403 Forbidden` apabila pengguna mengakses modul di luar wewenangnya.

### Pembagian Hak Akses (2 Role Wajib)

| Modul / Fitur Admin | Route Prefix | `admin` | `editor` | Keterangan |
| :--- | :--- | :---: | :---: | :--- |
| Dashboard Ringkasan | `/admin/dashboard` | Akses Penuh | Akses Penuh | Statistik konten & jadwal kapal latih |
| Modul Khusus: Pelatihan & Kapal Latih | `/admin/maritime-courses` | CRUD Penuh | CRUD Penuh | Pengelolaan `maritime_courses` |
| Berita Kampus | `/admin/posts` | CRUD Penuh | CRUD Penuh | Pengelolaan artikel berita |
| Pengumuman | `/admin/announcements` | CRUD Penuh | CRUD Penuh | Pengelolaan pengumuman kampus |
| Program Studi | `/admin/study-programs` | CRUD Penuh | Ditolak (`403`) | Master data akademik khusus Admin |
| Fasilitas Kampus | `/admin/facilities` | CRUD Penuh | Ditolak (`403`) | Master fasilitas khusus Admin |
| Manajemen Pengguna | `/admin/users` | CRUD Penuh | **Ditolak (`403`)** | Wajib ditolak `403` untuk `editor` |

---

## 5. Struktur Data & Skema Tabel Utama
Sistem menggunakan **5 tabel utama selain `users`** (memenuhi syarat minimal 4 tabel utama selain `users`). Seluruh konten publik memiliki kolom `slug` dengan indeks `UNIQUE`.

### 5.1. `users`
- `id` (PK, bigint)
- `name` (string)
- `email` (string, unique)
- `password` (string, hashed)
- `role` (string: `'admin'` | `'editor'`, default `'editor'`)
- `remember_token`, `created_at`, `updated_at`

### 5.2. `maritime_courses` *(Tabel Modul Khusus)*
- `id` (PK, bigint)
- `title` (string, 255) — Nama pelatihan bahari atau agenda pelayaran kapal latih
- `slug` (string, unique) — URL ramah SEO
- `course_type` (string) — `'pelatihan_bahari'` | `'kapal_latih'` | `'sertifikasi'`
- `vessel_name` (string, nullable) — Nama kapal latih (contoh: *KN Nusantara Jaya*, *KM Samudra Bakti*)
- `route_or_location` (string) — Rute pelayaran (contoh: *Banjarmasin - Makassar - Surabaya*) atau lokasi pusdiklat
- `instructor_or_captain` (string) — Nama nakhoda atau instruktur utama
- `start_date` (date) — Tanggal mulai / keberangkatan
- `end_date` (date) — Tanggal selesai / sandar kembali
- `quota` (integer) — Kuota maksimal peserta/taruna
- `registered_count` (integer, default 0) — Jumlah peserta terdaftar
- `fee` (decimal 12,2, default 0) — Biaya pelatihan (`0` jika dibiayai kampus/beasiswa)
- `status` (string) — `'upcoming'` | `'open'` | `'ongoing'` | `'completed'`
- `description` (text) — Deskripsi lengkap kegiatan dan materi
- `requirements` (text, nullable) — Persyaratan peserta
- `image` (string, nullable) — Path/URL gambar di storage
- `is_published` (boolean, default true)
- `created_at`, `updated_at`

### 5.3. `posts` *(Berita Kampus)*
- `id` (PK, bigint)
- `user_id` (FK -> `users.id`, cascade/null on delete)
- `title` (string)
- `slug` (string, unique)
- `category` (string) — `'akademik'` | `'kemaritiman'` | `'riset'` | `'kemahasiswaan'`
- `excerpt` (text, nullable)
- `content` (longText)
- `thumbnail` (string, nullable)
- `is_published` (boolean, default true)
- `published_at` (timestamp, nullable)
- `created_at`, `updated_at`

### 5.4. `announcements` *(Pengumuman)*
- `id` (PK, bigint)
- `user_id` (FK -> `users.id`)
- `title` (string)
- `slug` (string, unique)
- `content` (text)
- `priority` (string) — `'normal'` | `'penting'` | `'mendesak'`
- `attachment_url` (string, nullable)
- `is_active` (boolean, default true)
- `published_at` (date)
- `expires_at` (date, nullable)
- `created_at`, `updated_at`

### 5.5. `study_programs` *(Program Studi)*
- `id` (PK, bigint)
- `name` (string)
- `slug` (string, unique)
- `code` (string, unique)
- `degree_level` (string) — `'D3'` | `'D4'` | `'S1'`
- `accreditation` (string) — `'Unggul'` | `'Baik Sekali'` | `'Baik'`
- `head_of_program` (string)
- `description` (text)
- `career_prospects` (text, nullable)
- `image` (string, nullable)
- `is_active` (boolean, default true)
- `created_at`, `updated_at`

### 5.6. `facilities` *(Fasilitas Kampus)*
- `id` (PK, bigint)
- `name` (string)
- `slug` (string, unique)
- `category` (string) — `'simulator'` | `'kapal_latih'` | `'laboratorium'` | `'kampus'`
- `location` (string)
- `capacity` (string, nullable)
- `description` (text)
- `image` (string, nullable)
- `is_featured` (boolean, default true)
- `created_at`, `updated_at`

---

## 6. Persyaratan Non-Fungsional & Teknis
1. **Validasi Server**: Seluruh form input admin wajib divalidasi di server (tipe data, wajib isi, format tanggal `end_date >= start_date`, format gambar `jpg/png/webp` maks 2 MB, dan keunikan `slug`/`email`).
2. **Slug Unik**: Pembuatan `slug` otomatis dari judul dengan penanganan duplikasi (penambahan sufiks unik bila judul sama) serta validasi unik pada update.
3. **Paginasi**: Daftar data di halaman publik dan tabel CRUD admin menggunakan paginasi Laravel (`paginate()`).
4. **Responsivitas**: Bebas horizontal overflow dan nyaman dibaca pada viewport `360 px` (mobile) serta `1366 px` (desktop).
5. **Keamanan**: File `.env`, kredensial Supabase, dan API key tidak pernah disimpan di repositori Git.

---

## 7. Kriteria Selesai (Definition of Done)
- [ ] Dokumen `docs/PRD.md`, `AGENTS.md`, `docs/prompt-desain.md`, `docs/prompt-frontend.md`, dan `docs/prompt-backend.md` tersedia lengkap.
- [ ] Desain antarmuka dibuat di Google Stitch, direvisi minimal 2 kali, dan diekspor melalui MCP Stitch ke folder `design/`.
- [ ] Seluruh halaman publik (termasuk modul khusus `/pelatihan-bahari`) tampil rapi pada ukuran `360 px` dan `1366 px`.
- [ ] Login, pembagian role `admin` dan `editor`, serta seluruh CRUD berfungsi penuh dengan validasi server dan paginasi.
- [ ] Minimal **5 Feature Test** lulus melalui `php artisan test`, termasuk pengujian bahwa role `editor` ditolak (`403`) saat mengakses manajemen pengguna (`/admin/users`).
- [ ] Database berhasil dimigrasikan ke PostgreSQL di Supabase (`migrate --seed`) dengan Data API nonaktif, dan unggahan gambar tersimpan ke Supabase Storage.
- [ ] Aplikasi berhasil di-deploy ke Vercel dan fitur publik maupun admin dapat diakses secara online.
