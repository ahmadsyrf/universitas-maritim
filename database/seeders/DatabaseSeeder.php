<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\MaritimeCourse;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@unimar.ac.id'],
            [
                'name' => 'Ahmad Syarif (Admin)',
                'role' => 'admin',
                'password' => Hash::make('AdminUnimar2026!'),
                'email_verified_at' => now(),
            ]
        );

        $editor = User::updateOrCreate(
            ['email' => 'editor@unimar.ac.id'],
            [
                'name' => 'Taruna Editor Bahari',
                'role' => 'editor',
                'password' => Hash::make('EditorUnimar2026!'),
                'email_verified_at' => now(),
            ]
        );

        $courses = [
            [
                'title' => 'Pelayaran Praktik Navigasi Astronomi & Radar ALKI II',
                'slug' => 'pelayaran-praktik-navigasi-astronomi-radar-alki-ii',
                'course_type' => 'kapal_latih',
                'vessel_name' => 'KN Nusantara Jaya',
                'route_or_location' => 'Banjarmasin – Makassar – Surabaya',
                'instructor_or_captain' => 'Capt. H. Hendra Samudra, M.Mar.',
                'start_date' => '2027-01-15',
                'end_date' => '2027-01-29',
                'quota' => 40,
                'registered_count' => 31,
                'fee' => 0,
                'status' => 'open',
                'description' => 'Pelayaran praktik lintas Alur Laut Kepulauan Indonesia II di atas Kapal Latih KN Nusantara Jaya. Taruna mempraktikkan penentuan posisi kapal dengan sextant astronomi, pembacaan ECDIS, manuver olah gerak kapal di alur sempit, serta prosedur jaga anjungan 24 jam sesuai standar STCW IMO.',
                'requirements' => 'Taruna aktif semester III ke atas, lulus mata kuliah Navigasi Datar, memiliki sertifikat Basic Safety Training (BST) aktif, dan surat keterangan sehat maritim.',
                'image' => '/images/kapal-latih-nusantara.jpg',
                'is_published' => true,
            ],
            [
                'title' => 'Diklat Sertifikasi Basic Safety Training (BST) STCW Amandemen Manila',
                'slug' => 'diklat-sertifikasi-basic-safety-training-bst-stcw',
                'course_type' => 'sertifikasi',
                'vessel_name' => 'Pusdiklat Keselamatan Bahari UNIMAR',
                'route_or_location' => 'Kampus Pesisir UNIMAR & Kolam Latih Survival',
                'instructor_or_captain' => 'Capt. Rina Kusumawardhani, M.Sc.',
                'start_date' => '2027-01-20',
                'end_date' => '2027-01-27',
                'quota' => 36,
                'registered_count' => 28,
                'fee' => 1450000,
                'status' => 'open',
                'description' => 'Pelatihan keselamatan dasar kepelautan mencakup Personal Survival Techniques (PST), Fire Prevention and Fire Fighting (FPFF), Elementary First Aid (EFA), serta Personal Safety and Social Responsibilities (PSSR). Terbuka bagi mahasiswa, pelaut pemula, dan kru kapal niaga.',
                'requirements' => 'Usia minimal 18 tahun, fotokopi KTP, surat bebas buta warna dari klinik kesehatan pelayaran.',
                'image' => '/images/diklat-bst-survival.jpg',
                'is_published' => true,
            ],
            [
                'title' => 'Ekspedisi Riset Oseanografi & Pemetaan Batimetri Laut Jawa',
                'slug' => 'ekspedisi-riset-oseanografi-pemetaan-batimetri-laut-jawa',
                'course_type' => 'kapal_latih',
                'vessel_name' => 'KM Samudra Bakti',
                'route_or_location' => 'Pelabuhan Trisakti – Kepulauan Karimunjawa – Tanjung Perak',
                'instructor_or_captain' => 'Dr. Eng. Fajar Bahari, S.Kel., M.T.',
                'start_date' => '2027-02-05',
                'end_date' => '2027-02-16',
                'quota' => 25,
                'registered_count' => 18,
                'fee' => 0,
                'status' => 'upcoming',
                'description' => 'Pelayaran kolaborasi riset dosen dan mahasiswa untuk pengambilan sampel arus laut, salinitas CTD, serta pemetaan dasar laut menggunakan Multibeam Echosounder di perairan Laut Jawa.',
                'requirements' => 'Mahasiswa Ilmu Kelautan atau Teknik Perkapalan, mampu mengoperasikan perangkat lunak pemetaan GIS dasar.',
                'image' => '/images/kapal-riset-samudra.jpg',
                'is_published' => true,
            ],
            [
                'title' => 'Pelatihan Intensif Full Mission Bridge Simulator (FMBS) & ARPA',
                'slug' => 'pelatihan-intensif-full-mission-bridge-simulator-arpa',
                'course_type' => 'pelatihan_bahari',
                'vessel_name' => 'Simulator Anjungan 360 Derajat',
                'route_or_location' => 'Gedung Pusat Simulator Maritim Lt. 3',
                'instructor_or_captain' => 'Capt. Budi Santoso, M.Mar.',
                'start_date' => '2027-01-10',
                'end_date' => '2027-01-14',
                'quota' => 20,
                'registered_count' => 16,
                'fee' => 850000,
                'status' => 'ongoing',
                'description' => 'Simulasi pengendalian kapal tanker dan kontainer dalam kondisi cuaca ekstrem, kabut tebal, dan lalu lintas selat padat menggunakan radar ARPA serta sistem kemudi terintegrasi.',
                'requirements' => 'Memahami dasar COLREGs (Peraturan Pencegahan Tubrukan di Laut).',
                'image' => '/images/fasilitas-bridge-simulator.jpg',
                'is_published' => true,
            ],
            [
                'title' => 'Pelatihan Manajemen Permesinan Kapal Diesel Utama & Otomasi Kamar Mesin',
                'slug' => 'pelatihan-manajemen-permesinan-kapal-diesel-utama',
                'course_type' => 'pelatihan_bahari',
                'vessel_name' => 'KM Samudra Bakti',
                'route_or_location' => 'Dermaga Pendidikan UNIMAR – Balikpapan',
                'instructor_or_captain' => 'Ir. Rahmat Hidayatullah, ATT-I, M.T.',
                'start_date' => '2027-02-18',
                'end_date' => '2027-02-26',
                'quota' => 24,
                'registered_count' => 14,
                'fee' => 950000,
                'status' => 'open',
                'description' => 'Praktik langsung perawatan mesin induk kapal, sistem bahan bakar marine diesel, sinkronisasi generator bantu, dan pemantauan ruang kontrol kamar mesin (Engine Control Room).',
                'requirements' => 'Taruna Teknika / Teknik Perkapalan atau teknisi kapal dengan pengalaman dasar mesin diesel.',
                'image' => '/images/prodi-teknika.jpeg',
                'is_published' => true,
            ],
            [
                'title' => 'Sertifikasi Advanced Fire Fighting (AFF) & Penyelamatan Kapal',
                'slug' => 'sertifikasi-advanced-fire-fighting-aff-penyelamatan-kapal',
                'course_type' => 'sertifikasi',
                'vessel_name' => 'Mockup Dek Kapal Damkar UNIMAR',
                'route_or_location' => 'Area Latih Pemadam Kebakaran Dermaga UNIMAR',
                'instructor_or_captain' => 'Komandan Latih Arif Wibowo, M.Mar.',
                'start_date' => '2027-03-03',
                'end_date' => '2027-03-08',
                'quota' => 30,
                'registered_count' => 11,
                'fee' => 1750000,
                'status' => 'upcoming',
                'description' => 'Pelatihan taktis komando pemadaman kebakaran di ruang tertutup kapal, penggunaan SCBA, sistem CO2 tetap, dan prosedur evakuasi darurat di laut lepas.',
                'requirements' => 'Wajib telah memiliki sertifikat Basic Safety Training (BST) yang masih berlaku.',
                'image' => '/images/diklat-damkar-aff.jpg',
                'is_published' => true,
            ],
            [
                'title' => 'Pelayaran Bakti Pesisir & Pengiriman Logistik Pulau Terluar',
                'slug' => 'pelayaran-bakti-pesisir-pengiriman-logistik-pulau-terluar',
                'course_type' => 'kapal_latih',
                'vessel_name' => 'KN Nusantara Jaya',
                'route_or_location' => 'Banjarmasin – Kotabaru – Pulau Sebuku',
                'instructor_or_captain' => 'Capt. H. Hendra Samudra, M.Mar.',
                'start_date' => '2026-11-10',
                'end_date' => '2026-11-20',
                'quota' => 45,
                'registered_count' => 45,
                'fee' => 0,
                'status' => 'completed',
                'description' => 'Pelayaran pengabdian masyarakat pesisir oleh sivitas akademika UNIMAR yang menggabungkan praktik manajemen muatan kapal, pelayanan kesehatan pesisir, dan edukasi keselamatan nelayan.',
                'requirements' => 'Telah selesai dilaksanakan pada semester ganjil.',
                'image' => '/images/fasilitas-dermaga.jpg',
                'is_published' => true,
            ],
        ];

        foreach ($courses as $course) {
            MaritimeCourse::updateOrCreate(['slug' => $course['slug']], $course);
        }

        $programs = [
            [
                'name' => 'D3 Nautika & Kepelautan Niaga',
                'slug' => 'd3-nautika-kepelautan-niaga',
                'code' => 'NTK-D3',
                'degree_level' => 'D3',
                'accreditation' => 'Unggul',
                'head_of_program' => 'Capt. M. Ridwan Syahputra, M.Mar.',
                'description' => 'Program vokasi kepelautan berstandar internasional IMO STCW yang mencetak perwira dek (Deck Officer) andal dalam navigasi elektronik, olah gerak kapal, hukum maritim, dan penanganan muatan.',
                'career_prospects' => 'Perwira Navigasi Kapal Niaga Internasional (ANT-III), Marine Inspector, Nahkoda Kapal Penumpang/Kargo, Perwira Pandu Pelabuhan.',
                'image' => '/images/prodi-nautika.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'D3 Teknika Permesinan Kapal',
                'slug' => 'd3-teknika-permesinan-kapal',
                'code' => 'TKN-D3',
                'degree_level' => 'D3',
                'accreditation' => 'Unggul',
                'head_of_program' => 'Ir. H. Darmawan Putra, ATT-I, M.T.',
                'description' => 'Mempelajari pengoperasian, perawatan, dan sistem otomasi mesin penggerak utama kapal, kelistrikan kapal, sistem refrigerasi, dan keselamatan kamar mesin.',
                'career_prospects' => 'Perwira Mesin Kapal (ATT-III), Chief Engineer Armada Pelayaran, Superintendent Teknik Galangan, Teknisi Lepas Pantai (Offshore).',
                'image' => '/images/prodi-teknika.jpeg',
                'is_active' => true,
            ],
            [
                'name' => 'S1 Teknik Perkapalan & Rekayasa Maritim',
                'slug' => 's1-teknik-perkapalan-rekayasa-maritim',
                'code' => 'TPK-S1',
                'degree_level' => 'S1',
                'accreditation' => 'Unggul',
                'head_of_program' => 'Dr. Ir. Bagus Prasetyo, S.T., M.Eng.',
                'description' => 'Fokus pada rancang bangun hidrodinamika kapal, konstruksi lambung kapal baja dan komposit, teknologi pengelasan bawah air, serta manajemen industri galangan kapal modern.',
                'career_prospects' => 'Naval Architect, Surveyor Biro Klasifikasi (BKI/Lloyd), Project Engineer Galangan Kapal, Konsultan Struktur Bangunan Lepas Pantai.',
                'image' => '/images/prodi-perkapalan.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'S1 Manajemen Pelabuhan & Logistik Maritim',
                'slug' => 's1-manajemen-pelabuhan-logistik-maritim',
                'code' => 'MPL-S1',
                'degree_level' => 'S1',
                'accreditation' => 'Baik Sekali',
                'head_of_program' => 'Dr. Siti Nurhaliza, S.E., M.Log.',
                'description' => 'Mengintegrasikan manajemen rantai pasok global, operasional terminal peti kemas digital, kepabeanan ekspor-impor, serta ekonomi transportasi laut kepulauan.',
                'career_prospects' => 'Manajer Operasional Terminal Peti Kemas, Spesialis Ekspor-Impor & Kepabeanan, Perencana Rantai Pasok Pelayaran, Analis Tol Laut.',
                'image' => '/images/prodi-pelabuhan.webp',
                'is_active' => true,
            ],
            [
                'name' => 'S1 Ilmu Kelautan & Oseanografi Terapan',
                'slug' => 's1-ilmu-kelautan-oseanografi-terapan',
                'code' => 'IKO-S1',
                'degree_level' => 'S1',
                'accreditation' => 'Baik Sekali',
                'head_of_program' => 'Dr. Eng. Fajar Bahari, S.Kel., M.T.',
                'description' => 'Mengkaji dinamika fisik oseanografi, penginderaan jauh satelit kelautan, konservasi ekosistem pesisir, pemetaan hidrografi, dan mitigasi perubahan iklim laut tropis.',
                'career_prospects' => 'Peneliti Oseanografi, Spesialis Hidrografi & Pemetaan Laut, Konsultan Lingkungan Pesisir (AMDAL), Analis Data Cuaca Maritim.',
                'image' => '/images/prodi-oseanografi.jpg',
                'is_active' => true,
            ],
        ];

        foreach ($programs as $program) {
            StudyProgram::updateOrCreate(['slug' => $program['slug']], $program);
        }

        $facilities = [
            [
                'name' => 'Full Mission Bridge Simulator 360°',
                'slug' => 'full-mission-bridge-simulator-360',
                'category' => 'simulator',
                'location' => 'Gedung Pusat Simulator Maritim Lt. 3',
                'capacity' => '20 Taruna / Sesi',
                'description' => 'Simulator anjungan kapal berpandangan visual 360 derajat yang mereplikasi navigasi kapal kargo, tanker, dan kapal cepat di puluhan pelabuhan internasional.',
                'image' => '/images/fasilitas-bridge-simulator.jpg',
                'is_featured' => true,
            ],
            [
                'name' => 'Kapal Latih KN Nusantara Jaya',
                'slug' => 'kapal-latih-kn-nusantara-jaya',
                'category' => 'kapal_latih',
                'location' => 'Dermaga Pendidikan Terpadu UNIMAR',
                'capacity' => '60 Taruna & 18 Kru Instruktur',
                'description' => 'Armada kapal latih utama milik UNIMAR sepanjang 52 meter yang dilengkapi radar ARPA ganda, ECDIS modern, laboratorium basah oseanografi, dan akomodasi pelayaran jarak jauh.',
                'image' => '/images/kapal-latih-nusantara.jpg',
                'is_featured' => true,
            ],
            [
                'name' => 'Dermaga Pendidikan & Kolam Latih Survival',
                'slug' => 'dermaga-pendidikan-kolam-latih-survival',
                'category' => 'kampus',
                'location' => 'Zona Pesisir Selatan Kampus UNIMAR',
                'capacity' => '100 Peserta Diklat',
                'description' => 'Fasilitas sandar kapal latih sekaligus pusat pelatihan peluncuran sekoci penyelamat (davits lifeboat), liferaft, dan latihan bertahan hidup di laut.',
                'image' => '/images/fasilitas-dermaga.jpg',
                'is_featured' => true,
            ],
            [
                'name' => 'Laboratorium Oseanografi & Hidrodinamika Kapal',
                'slug' => 'laboratorium-oseanografi-hidrodinamika-kapal',
                'category' => 'laboratorium',
                'location' => 'Gedung Riset Kelautan Lt. 1–2',
                'capacity' => '40 Peneliti & Mahasiswa',
                'description' => 'Dilengkapi tangki uji tarik model lambung kapal (towing tank), instrumen CTD, multibeam sonar, serta stasiun pemantau pasang surut dan cuaca maritim real-time.',
                'image' => '/images/fasilitas-lab-hidro.jpg',
                'is_featured' => true,
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::updateOrCreate(['slug' => $facility['slug']], $facility);
        }

        $posts = [
            [
                'user_id' => $admin->id,
                'title' => 'Kapal Latih KN Nusantara Jaya Lepas Sauh Bawa 40 Taruna Menuju Makassar',
                'slug' => 'kapal-latih-kn-nusantara-jaya-lepas-sauh-menuju-makassar',
                'category' => 'kemaritiman',
                'excerpt' => 'Sebanyak 40 taruna Nautika dan Teknika memulai pelayaran praktik navigasi samudra melintasi alur pelayaran ALKI II selama 14 hari.',
                'content' => "Universitas Maritim Nusantara (UNIMAR) secara resmi melepas keberangkatan Kapal Latih KN Nusantara Jaya dari Dermaga Pendidikan Terpadu.\n\nPelayaran ini bertujuan mengasah kecakapan praktis taruna dalam bernavigasi astronomi, manajemen kamar mesin, serta komunikasi radio maritim GMDSS di jalur pelayaran niaga aktif.\n\nRektor UNIMAR menegaskan bahwa pengalaman berlayar langsung di laut lepas merupakan keunggulan utama lulusan UNIMAR dalam menjawab kebutuhan industri pelayaran nasional dan global.",
                'thumbnail' => '/images/kapal-latih-nusantara.jpg',
                'is_published' => true,
                'published_at' => now()->subDays(2),
            ],
            [
                'user_id' => $admin->id,
                'title' => 'UNIMAR Resmikan Pembaruan Full Mission Bridge Simulator Berbasis AI Cuaca',
                'slug' => 'unimar-resmikan-pembaruan-full-mission-bridge-simulator',
                'category' => 'akademik',
                'excerpt' => 'Pembaruan sistem simulator memungkinkan simulasi gelombang badai tropis dan manuver sandar kapal peti kemas generasi terbaru.',
                'content' => "Pusat Simulator Maritim UNIMAR kini dilengkapi modul pemodelan cuaca dinamis yang terkalibrasi dengan karakteristik perairan kepulauan Indonesia.\n\nFasilitas ini tidak hanya digunakan pada perkuliahan reguler D3 Nautika, tetapi juga terbuka bagi program pelatihan penyegaran perwira pelayaran mitra industri.",
                'thumbnail' => '/images/fasilitas-bridge-simulator.jpg',
                'is_published' => true,
                'published_at' => now()->subDays(5),
            ],
            [
                'user_id' => $editor->id,
                'title' => 'Tim Riset Teknik Perkapalan Raih Juara Desain Kapal Patroli Ramah Lingkungan',
                'slug' => 'tim-riset-teknik-perkapalan-raih-juara-desain-kapal-patroli',
                'category' => 'kemahasiswaan',
                'excerpt' => 'Inovasi lambung katamaran bertenaga hibrida surya-diesel karya mahasiswa UNIMAR berhasil menyabet penghargaan terbaik tingkat nasional.',
                'content' => "Tim mahasiswa Program Studi S1 Teknik Perkapalan & Rekayasa Maritim UNIMAR berhasil meraih Juara 1 Kompetisi Inovasi Kapal Nasional.\n\nDesain kapal patroli pesisir tersebut mengoptimalkan efisiensi hidrodinamika sehingga mampu menekan konsumsi bahan bakar hingga 28 persen pada kecepatan jelajah.",
                'thumbnail' => '/images/berita-juara-kapal.jpg',
                'is_published' => true,
                'published_at' => now()->subDays(9),
            ],
            [
                'user_id' => $editor->id,
                'title' => 'Kolaborasi Ekspedisi Batimetri Laut Jawa Hasilkan Peta Alur Pelayaran Baru',
                'slug' => 'kolaborasi-ekspedisi-batimetri-laut-jawa-peta-alur-baru',
                'category' => 'riset',
                'excerpt' => 'Data multibeam echosounder dari KM Samudra Bakti membantu pemutakhiran keselamatan navigasi kapal niaga di perairan dangkal.',
                'content' => "Tim peneliti Ilmu Kelautan & Oseanografi Terapan UNIMAR merampungkan pengolahan data survei hidrografi seluas 420 kilometer persegi.\n\nHasil riset ini diserahkan kepada otoritas kenavigasian sebagai kontribusi nyata kampus bagi keselamatan pelayaran nasional.",
                'thumbnail' => '/images/kapal-riset-samudra.jpg',
                'is_published' => true,
                'published_at' => now()->subDays(14),
            ],
        ];

        foreach ($posts as $post) {
            Post::updateOrCreate(['slug' => $post['slug']], $post);
        }

        $announcements = [
            [
                'user_id' => $admin->id,
                'title' => 'Pendaftaran Pelayaran Praktik Semester Genap KN Nusantara Jaya Dibuka',
                'slug' => 'pendaftaran-pelayaran-praktik-semester-genap-kn-nusantara-jaya',
                'content' => 'Diumumkan kepada seluruh Taruna Semester IV Program Studi D3 Nautika dan D3 Teknika bahwa pendaftaran gelombang pertama Pelayaran Praktik KN Nusantara Jaya dibuka hingga 10 Januari 2027. Segera lengkapi berkas pemeriksaan kesehatan maritim dan sertifikat BST aktif.',
                'priority' => 'mendesak',
                'is_active' => true,
                'published_at' => now()->subDay()->toDateString(),
                'expires_at' => '2027-01-14',
            ],
            [
                'user_id' => $admin->id,
                'title' => 'Jadwal Uji Kompetensi Sertifikasi Basic Safety Training (BST) Batch Januari',
                'slug' => 'jadwal-uji-kompetensi-sertifikasi-bst-batch-januari',
                'content' => 'Peserta Diklat BST Batch Januari wajib hadir 30 menit sebelum apel pembukaan di Dermaga Pendidikan UNIMAR dengan membawa perlengkapan wearpack keselamatan lengkap.',
                'priority' => 'penting',
                'is_active' => true,
                'published_at' => now()->subDays(3)->toDateString(),
                'expires_at' => '2027-01-25',
            ],
            [
                'user_id' => $editor->id,
                'title' => 'Beasiswa Mitra Pelayaran Nasional Tahun Akademik 2026/2027',
                'slug' => 'beasiswa-mitra-pelayaran-nasional-2026-2027',
                'content' => 'Program beasiswa ikatan dinas bersama 12 perusahaan pelayaran niaga nasional kembali dibuka bagi mahasiswa berprestasi dengan IPK minimal 3.25.',
                'priority' => 'normal',
                'is_active' => true,
                'published_at' => now()->subDays(7)->toDateString(),
                'expires_at' => '2027-02-28',
            ],
        ];

        foreach ($announcements as $announcement) {
            Announcement::updateOrCreate(['slug' => $announcement['slug']], $announcement);
        }
    }
}
