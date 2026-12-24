@extends('layouts.public')

@section('title', 'Profil & Visi-Misi — Universitas Maritim Nusantara')

@section('content')
    <section class="bg-[#0a2540] text-white py-12 border-b border-sky-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-xs uppercase tracking-wider text-amber-400 font-bold mb-2">Tentang Institusi</p>
            <h1 class="font-display font-extrabold text-3xl sm:text-4xl">Profil &amp; Visi-Misi UNIMAR</h1>
            <p class="text-sky-100 text-sm sm:text-base mt-2 max-w-2xl">
                Sejarah pengabdian, nilai dasar taruna samudra, dan komitmen Universitas Maritim Nusantara dalam memajukan pendidikan kelautan Indonesia.
            </p>
        </div>
    </section>

    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-10 shadow-sm grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-4">
                    <div class="w-64 mx-auto rounded-2xl overflow-hidden shadow-md bg-[#0a2540] border border-slate-200">
                        <img src="/images/rector-portrait.jpg" alt="Rektor UNIMAR" class="w-full h-72 object-cover object-top">
                        <div class="p-3 text-center text-white text-xs font-bold border-t border-amber-500/40">
                            Prof. Dr. Ir. H. Samudra Wijaya, M.Mar.E.
                        </div>
                    </div>
                </div>
                <div class="lg:col-span-8 space-y-4">
                    <h2 class="font-display font-bold text-2xl text-[#0a2540]">Sejarah &amp; Jati Diri Kampus Pesisir</h2>
                    <p class="text-slate-600 leading-relaxed text-sm sm:text-base">
                        Didirikan di jantung jalur pelayaran Kalimantan dan Alur Laut Kepulauan Indonesia II, <strong>Universitas Maritim Nusantara (UNIMAR)</strong> hadir untuk menjawab kebutuhan tenaga ahli kepelautan niaga, arsitek perkapalan, manajer pelabuhan modern, dan ilmuwan oseanografi.
                    </p>
                    <p class="text-slate-600 leading-relaxed text-sm sm:text-base">
                        Dengan dukungan {{ $studyProgramsCount }} program studi unggulan serta dua armada kapal latih aktif (<em>KN Nusantara Jaya</em> dan <em>KM Samudra Bakti</em>), UNIMAR menerapkan kurikulum berbasis praktik nyata di laut lepas.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
                    <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-bold uppercase">Visi Institusi</span>
                    <h3 class="font-display font-bold text-xl text-[#0a2540] mt-3 mb-3">
                        Universitas Maritim Berkelas Dunia Berbasis Inovasi Kepulauan
                    </h3>
                    <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                        "Menjadi pusat keunggulan pendidikan tinggi, pelatihan bahari, dan riset teknologi kemaritiman tropis yang berdaya saing internasional serta berkontribusi nyata bagi kedaulatan maritim nusantara pada tahun 2035."
                    </p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
                    <span class="px-3 py-1 rounded-full bg-sky-100 text-sky-800 text-xs font-bold uppercase">Misi Utama</span>
                    <ul class="mt-4 space-y-3 text-sm sm:text-base text-slate-600 list-disc pl-5">
                        <li>Menyelenggarakan pendidikan tinggi akademik dan vokasi kepelautan berstandar nasional serta IMO STCW.</li>
                        <li>Mengelola program pelatihan bahari dan pelayaran kapal latih yang terintegrasi dengan industri pelayaran.</li>
                        <li>Melaksanakan riset terapan perkapalan, logistik pelabuhan, dan konservasi ekosistem laut.</li>
                        <li>Menjalankan pengabdian masyarakat pesisir dan pulau-pulau terluar secara berkelanjutan.</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
@endsection
