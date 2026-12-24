# Prompt Backend — Migration, Autentikasi, Role, CRUD Admin & Feature Test
## Tugas 9: Implementasi Backend Laravel 13 & Modul Khusus `maritime_courses`

Prompt ini digunakan untuk membangun seluruh lapisan backend, skema database, autentikasi, pembagian hak akses 2 role (`admin` dan `editor`), CRUD panel admin, serta pengujian otomatis (`php artisan test`).

---

## Prompt Implementasi Backend

```text
Berdasarkan docs/PRD.md dan AGENTS.md, bangun backend lengkap Portal Universitas Maritim Nusantara (UNIMAR) di Laravel 13 dengan ketentuan berikut:

1. Database Migrations, Models, & Seeders (Kompatibel MySQL, PostgreSQL, dan SQLite Testing):
   - `users`: tambahkan kolom `role` ('admin' | 'editor', default 'editor') dengan indeks.
   - `maritime_courses` (Modul Khusus): `title`, `slug` (unique), `course_type` ('pelatihan_bahari' | 'kapal_latih' | 'sertifikasi'), `vessel_name`, `route_or_location`, `instructor_or_captain`, `start_date`, `end_date`, `quota`, `registered_count`, `fee`, `status` ('upcoming' | 'open' | 'ongoing' | 'completed'), `description`, `requirements`, `image`, `is_published`, timestamps.
   - `posts`: `user_id` (FK), `title`, `slug` (unique), `category`, `excerpt`, `content`, `thumbnail`, `is_published`, `published_at`, timestamps.
   - `announcements`: `user_id` (FK), `title`, `slug` (unique), `content`, `priority` ('normal' | 'penting' | 'mendesak'), `attachment_url`, `is_active`, `published_at`, `expires_at`, timestamps.
   - `study_programs`: `name`, `slug` (unique), `code` (unique), `degree_level`, `accreditation`, `head_of_program`, `description`, `career_prospects`, `image`, `is_active`, timestamps.
   - `facilities`: `name`, `slug` (unique), `category`, `location`, `capacity`, `description`, `image`, `is_featured`, timestamps.
   - Buat `DatabaseSeeder` realistis bertema Universitas Maritim Nusantara (akun Admin & Editor, jadwal pelayaran KN Nusantara Jaya & KM Samudra Bakti, pelatihan BST/Simulator, prodi kemaritiman, fasilitas, berita, dan pengumuman).

2. Autentikasi & Role Middleware (`admin` vs `editor`):
   - Bangun `AuthController` untuk login (`/login`), logout (`POST /logout`), dan redirect ke `/admin/dashboard`.
   - Buat middleware `RoleMiddleware` (`role:admin` dan `role:admin,editor`) yang mengembalikan HTTP `403 Forbidden` jika role pengguna tidak sesuai.
   - Role `admin`: akses penuh ke seluruh modul CRUD termasuk `/admin/users`, `/admin/study-programs`, dan `/admin/facilities`.
   - Role `editor`: akses ke `/admin/dashboard`, `/admin/maritime-courses`, `/admin/posts`, dan `/admin/announcements`, namun WAJIB ditolak `403 Forbidden` pada `/admin/users*`, `/admin/study-programs*`, dan `/admin/facilities*`.

3. CRUD Admin, Validasi Server, Slug Unik, Paginasi, & Upload Gambar:
   - Bangun layout Admin CMS sesuai desain Stitch (`design/admin-maritime-courses.html`).
   - Implementasikan CRUD lengkap dengan validasi server ketat, paginasi (`paginate(10)`), pencarian/filter, dan generator `slug` unik otomatis (menangani judul kembar dengan sufiks angka unik).
   - Buat service upload media (`MediaStorageService`) yang mendukung penyimpanan lokal (`public` disk) saat development/testing dan penyimpanan cloud **Supabase Storage** di produksi melalui konfigurasi environment tanpa mengubah kode controller.

4. Pengujian Otomatis (`tests/Feature/` - Minimal 5 Feature Test):
   - Test 1: Halaman beranda dan katalog publik modul khusus `/pelatihan-bahari` merespons `200 OK` serta menampilkan data `maritime_courses`.
   - Test 2: Halaman detail publik `/pelatihan-bahari/{slug}`, `/berita/{slug}`, dan `/program-studi/{slug}` berfungsi berdasarkan `slug` unik.
   - Test 3: Pengguna dengan role `editor` ditolak (`403 Forbidden`) saat mengakses manajemen pengguna (`/admin/users` dan `POST /admin/users`), sedangkan `admin` berhasil (`200 OK`).
   - Test 4: Pengguna berwenang dapat membuat, mengubah, dan menghapus `maritime_courses` lengkap dengan pembuatan `slug` unik otomatis saat judul duplikat.
   - Test 5: Validasi server pada `maritime_courses` menolak data tidak valid (judul kosong, kuota negatif, atau `end_date` sebelum `start_date`).
   - Test 6: Paginasi pada daftar konten publik dan pencarian/filter `maritime_courses` berjalan akurat.
```
