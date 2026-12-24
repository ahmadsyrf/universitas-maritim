# Prompt Desain UI/UX (Google Stitch)
## Portal Universitas Maritim Nusantara — Project No. 13

Dokumen ini berisi prompt utama serta prompt revisi yang digunakan pada **Google Stitch** untuk merancang antarmuka portal **Universitas Maritim Nusantara (UNIMAR)** berdasarkan `docs/PRD.md`.

---

## 1. Prompt Utama — Halaman Beranda & Portal Publik (Desktop & Mobile)

```text
Design a modern, authoritative Indonesian maritime university web portal named "Universitas Maritim Nusantara (UNIMAR)" in Indonesian language.

Visual Style & Theme:
- Clean academic maritime aesthetic with Deep Navy (#0A2540), Ocean Blue/Teal (#0284C7), crisp White (#FFFFFF), Slate Gray (#F8FAFC) backgrounds, and Maritime Gold (#F59E0B) accents for badges and primary CTAs.
- Typography: Plus Jakarta Sans or Inter, high contrast, generous whitespace, responsive layout designed cleanly for 1366px desktop and 360px mobile screens.

Required Sections on the Public Homepage:
1. Top Navigation Bar: University crest logo "UNIMAR - Universitas Maritim Nusantara", menu links (Beranda, Profil, Program Studi, Pelatihan Bahari, Berita, Pengumuman, Fasilitas), and a "Portal Admin" login button.
2. Hero Section: Inspiring maritime campus & training vessel visual, headline "Mencetak Pemimpin & Inovator Kemaritiman Nusantara", subtitle about maritime technology, seamanship, and ocean science, two CTAs ("Jadwal Kapal Latih & Pelatihan" and "Jelajahi Program Studi"), plus 4 quick stats cards (5+ Program Studi Unggulan, 2 Armada Kapal Latih, 48+ Pelatihan Bahari/Tahun, 94% Serapan Lulusan).
3. Sambutan Rektor & Visi-Misi Section: Rector portrait card with quote from "Prof. Dr. Ir. H. Samudra Wijaya, M.Mar.E." alongside concise Visi & Misi pillars (Pendidikan Kepelautan Modern, Riset Kelautan Tropis, Kemitraan Pelayaran Global).
4. Featured Special Module — "Pelatihan Bahari & Jadwal Kapal Latih": Filter pills (Semua, Pelatihan Bahari, Jadwal Kapal Latih, Sertifikasi Pelaut) and 3 detailed course/voyage cards showing:
   - Status badge (Pendaftaran Dibuka / Akan Berlayar) & category tag
   - Course/Voyage Title (e.g., "Pelayaran Praktik Navigasi Astronomi Samudra", "Diklat Basic Safety Training (BST) IMO", "Ekspedisi Oseanografi Laut Jawa")
   - Training Vessel badge (e.g., "Kapal: KN Nusantara Jaya"), Route/Location ("Banjarmasin – Makassar – Surabaya"), Schedule dates, and Remaining Quota progress bar with "Lihat Detail" link.
5. Program Studi Section: Cards for D3 Nautika, D3 Teknika Permesinan Kapal, S1 Teknik Perkapalan, and S1 Manajemen Pelabuhan & Logistik Maritim with degree & accreditation badges.
6. Berita & Pengumuman Section: Two-column layout — left column with 3 illustrated campus news cards, right column with prioritized official announcements (Mendesak, Penting, Normal badges).
7. Fasilitas Kemaritiman Section: Visual showcase grid of Full Mission Bridge Simulator, Kapal Latih KN Nusantara Jaya, Dermaga Pendidikan Terpadu, and Laboratorium Oseanografi.
8. Footer: Dark Navy footer with university identity, coastal campus address, quick links, contact info, and copyright.
```

---

## 2. Prompt Halaman Khusus — Katalog Pelatihan Bahari & Jadwal Kapal Latih

```text
Design the dedicated public catalog page "Pelatihan Bahari & Jadwal Kapal Latih" for Universitas Maritim Nusantara (UNIMAR) in Indonesian, matching the Deep Navy (#0A2540), Ocean Blue (#0284C7), and Maritime Gold (#F59E0B) theme.

Include:
1. Header banner with breadcrumb (Beranda / Pelatihan Bahari & Kapal Latih), title, and short description of maritime training programs and training ship voyages.
2. Search & Filter bar: Keyword search input ("Cari pelatihan, nama kapal, atau rute pelayaran..."), dropdown/tabs for Jenis Program (Semua, Pelatihan Bahari, Jadwal Kapal Latih, Sertifikasi), Status filter (Dibuka, Akan Datang, Berlangsung, Selesai), and Reset button.
3. Grid of 6 structured `maritime_courses` cards displaying poster image, course type badge, status pill, title, vessel name ("KN Nusantara Jaya" / "KM Samudra Bakti"), voyage route or training center location, departure–arrival dates, instructor/captain name, quota indicator (e.g., "24 / 30 Taruna"), fee badge, and "Detail & Persyaratan" button.
4. Clean pagination bar at the bottom and consistent UNIMAR footer.
```

---

## 3. Prompt Halaman Admin Dashboard & CRUD Modul Khusus

```text
Design a clean, professional Admin CMS Dashboard for "Universitas Maritim Nusantara (UNIMAR)" focusing on managing "Pelatihan Bahari & Jadwal Kapal Latih (maritime_courses)" in Indonesian.

Include:
1. Left Sidebar (Deep Navy #0A2540): UNIMAR Admin branding, role badge ("Administrator"), navigation items: Dashboard, Pelatihan & Kapal Latih (active), Berita Kampus, Pengumuman, Program Studi, Fasilitas, and Manajemen Pengguna, plus Logout button at bottom.
2. Top Header: Page title "Manajemen Pelatihan Bahari & Jadwal Kapal Latih", active user profile info, and primary button "+ Tambah Jadwal / Pelatihan".
3. Summary KPI Row: 4 cards (Total Program Bahari, Pendaftaran Dibuka, Jadwal Kapal Latih Aktif, Total Kuota Peserta).
4. Data Table Card: Search input, filter by Jenis & Status, clean table columns (Judul & Slug, Jenis, Kapal Latih & Rute, Jadwal Mulai-Selesai, Kuota, Status, Aksi Edit/Hapus), and pagination controls.
```

---

## 4. Rencana Prompt Revisi di Google Stitch (Minimal 2 Kali Revisi — Tugas 4)

### Revisi 1 — Penajaman Informasi Jadwal Kapal Latih & Kontras Badge Status
```text
Revise the homepage and maritime courses section:
1. Add a highlighted "Info Armada Kapal Latih Aktif" strip inside the Pelatihan Bahari & Jadwal Kapal Latih section showing vessel specifications (KN Nusantara Jaya — Kapasitas 60 Taruna, Rute Aktif: Alur Laut Kepulauan Indonesia II) so the maritime identity stands out immediately.
2. Improve visual hierarchy and accessibility on course cards by making status badges high-contrast ("Pendaftaran Dibuka" in emerald green, "Segera Berlayar" in amber gold) and clearly displaying both vessel icon + route and start–end dates.
```

### Revisi 2 — Optimasi Tata Letak Pengumuman Prioritas & Responsivitas Navigasi
```text
Revise the layout for better scannability and mobile readiness:
1. Add a slim urgent announcement ticker bar right below the top navigation bar for high-priority campus/voyage notices ("Pengumuman Penting: Pendaftaran Pelayaran Praktik Semester Genap KN Nusantara Jaya telah dibuka").
2. Refine spacing, card padding, and button tap targets (minimum 44px height) across Hero, Program Studi, and Fasilitas cards so the design translates cleanly between 1366px desktop and 360px mobile viewports.
```
