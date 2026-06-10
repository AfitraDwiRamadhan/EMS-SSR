@extends('layouts.app')

@section('content')

<!-- HEADER SECTION -->
<section class="relative pt-40 pb-20 overflow-hidden">
    
    <!-- Decorative Background Shapes -->
    <div class="absolute top-0 right-1/3 w-[600px] h-[600px] bg-primary/20 blur-[120px] rounded-full mix-blend-multiply animate-blob"></div>
    <div class="absolute top-20 left-1/4 w-[400px] h-[400px] bg-yellow-300/30 blur-[120px] rounded-full mix-blend-multiply animate-blob animation-delay-2000"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-6 text-center">

        <div class="inline-flex items-center gap-3 px-5 py-2.5 rounded-full bg-white border border-gray-200 shadow-sm mb-6">
            <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            <span class="text-sm font-bold text-navy tracking-widest uppercase">Gallery & Activities</span>
        </div>

        <h1 class="text-5xl md:text-7xl font-heading font-extrabold text-navy tracking-tight mb-6">
            Jejak <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-yellow-400">Pengabdian</span>
        </h1>

        <p class="mt-4 text-slate-600 max-w-2xl mx-auto text-lg leading-relaxed font-medium">
            Dokumentasi eksklusif kegiatan emergency response, training medis, operasi roleplay, dan aktivitas harian tim EMS SUNSHYNE di lapangan.
        </p>

    </div>

</section>

<!-- MASONRY GALLERY SECTION -->
<section class="pb-32 relative z-20">

    <div class="max-w-7xl mx-auto px-6">

        <!-- Masonry Grid -->
        <div class="columns-1 md:columns-2 lg:columns-3 gap-6 space-y-6">

            <!-- ITEM 1 -->
            <div class="group relative overflow-hidden rounded-[2rem] border border-gray-100 bg-white shadow-sm hover:shadow-2xl transition-all duration-500 break-inside-avoid">
                <div class="relative h-[400px] w-full overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1584515933487-779824d29309?q=80&w=1200&auto=format&fit=crop"
                         class="h-full w-full object-cover group-hover:scale-110 transition duration-700 ease-in-out">
                    <!-- Gradient Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-navy/90 via-navy/40 to-transparent opacity-80 group-hover:opacity-100 transition-opacity duration-500"></div>
                </div>

                <!-- Floating Badge -->
                <div class="absolute top-6 right-6 px-4 py-1.5 bg-white/20 backdrop-blur-md border border-white/30 rounded-full">
                    <span class="text-white text-xs font-bold uppercase tracking-wider">Response</span>
                </div>

                <!-- Content -->
                <div class="absolute bottom-0 left-0 w-full p-8 translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                    <h3 class="text-2xl font-heading font-bold text-white mb-2">
                        Penanganan Kritis
                    </h3>
                    <div class="w-12 h-1 bg-primary rounded-full mb-4 opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100"></div>
                    <p class="text-gray-200 text-sm leading-relaxed opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-200">
                        Tim EMS melakukan tindakan cepat dalam situasi emergency response pada korban kecelakaan.
                    </p>
                </div>
            </div>

            <!-- ITEM 2 -->
            <div class="group relative overflow-hidden rounded-[2rem] border border-gray-100 bg-white shadow-sm hover:shadow-2xl transition-all duration-500 break-inside-avoid">
                <div class="relative h-[300px] w-full overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1579684385127-1ef15d508118?q=80&w=1200&auto=format&fit=crop"
                         class="h-full w-full object-cover group-hover:scale-110 transition duration-700 ease-in-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-navy/90 via-navy/40 to-transparent opacity-80 group-hover:opacity-100 transition-opacity duration-500"></div>
                </div>

                <div class="absolute top-6 right-6 px-4 py-1.5 bg-white/20 backdrop-blur-md border border-white/30 rounded-full">
                    <span class="text-white text-xs font-bold uppercase tracking-wider">Training</span>
                </div>

                <div class="absolute bottom-0 left-0 w-full p-8 translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                    <h3 class="text-2xl font-heading font-bold text-white mb-2">
                        EMT Bootcamp
                    </h3>
                    <div class="w-12 h-1 bg-primary rounded-full mb-4 opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100"></div>
                    <p class="text-gray-200 text-sm leading-relaxed opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-200">
                        Pelatihan intensif prosedur medis dan evakuasi untuk para Trainee baru.
                    </p>
                </div>
            </div>

            <!-- ITEM 3 -->
            <div class="group relative overflow-hidden rounded-[2rem] border border-gray-100 bg-white shadow-sm hover:shadow-2xl transition-all duration-500 break-inside-avoid">
                <div class="relative h-[480px] w-full overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1516549655169-df83a0774514?q=80&w=1200&auto=format&fit=crop"
                         class="h-full w-full object-cover group-hover:scale-110 transition duration-700 ease-in-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-navy/90 via-navy/40 to-transparent opacity-80 group-hover:opacity-100 transition-opacity duration-500"></div>
                </div>

                <div class="absolute top-6 right-6 px-4 py-1.5 bg-white/20 backdrop-blur-md border border-white/30 rounded-full">
                    <span class="text-white text-xs font-bold uppercase tracking-wider">Surgery</span>
                </div>

                <div class="absolute bottom-0 left-0 w-full p-8 translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                    <h3 class="text-2xl font-heading font-bold text-white mb-2">
                        Operasi Medis
                    </h3>
                    <div class="w-12 h-1 bg-primary rounded-full mb-4 opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100"></div>
                    <p class="text-gray-200 text-sm leading-relaxed opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-200">
                        Dokumentasi tindakan operasi bedah oleh tim dokter spesialis di ruang OK.
                    </p>
                </div>
            </div>

            <!-- ITEM 4 -->
            <div class="group relative overflow-hidden rounded-[2rem] border border-gray-100 bg-white shadow-sm hover:shadow-2xl transition-all duration-500 break-inside-avoid">
                <div class="relative h-[350px] w-full overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1526256262350-7da7584cf5eb?q=80&w=1200&auto=format&fit=crop"
                         class="h-full w-full object-cover group-hover:scale-110 transition duration-700 ease-in-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-navy/90 via-navy/40 to-transparent opacity-80 group-hover:opacity-100 transition-opacity duration-500"></div>
                </div>

                <div class="absolute top-6 right-6 px-4 py-1.5 bg-white/20 backdrop-blur-md border border-white/30 rounded-full">
                    <span class="text-white text-xs font-bold uppercase tracking-wider">Duty</span>
                </div>

                <div class="absolute bottom-0 left-0 w-full p-8 translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                    <h3 class="text-2xl font-heading font-bold text-white mb-2">
                        Patroli Harian
                    </h3>
                    <div class="w-12 h-1 bg-primary rounded-full mb-4 opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100"></div>
                    <p class="text-gray-200 text-sm leading-relaxed opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-200">
                        Aktivitas tim lapangan EMS SUNSHYNE selama menjalankan patroli di kota.
                    </p>
                </div>
            </div>

            <!-- ITEM 5 -->
            <div class="group relative overflow-hidden rounded-[2rem] border border-gray-100 bg-white shadow-sm hover:shadow-2xl transition-all duration-500 break-inside-avoid">
                <div class="relative h-[420px] w-full overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1581056771107-24ca5f033842?q=80&w=1200&auto=format&fit=crop"
                         class="h-full w-full object-cover group-hover:scale-110 transition duration-700 ease-in-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-navy/90 via-navy/40 to-transparent opacity-80 group-hover:opacity-100 transition-opacity duration-500"></div>
                </div>

                <div class="absolute top-6 right-6 px-4 py-1.5 bg-white/20 backdrop-blur-md border border-white/30 rounded-full">
                    <span class="text-white text-xs font-bold uppercase tracking-wider">Trauma Care</span>
                </div>

                <div class="absolute bottom-0 left-0 w-full p-8 translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                    <h3 class="text-2xl font-heading font-bold text-white mb-2">
                        Perawatan Trauma
                    </h3>
                    <div class="w-12 h-1 bg-primary rounded-full mb-4 opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100"></div>
                    <p class="text-gray-200 text-sm leading-relaxed opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-200">
                        Penanganan terpadu untuk pasien dengan indikasi trauma berat oleh dokter spesialis.
                    </p>
                </div>
            </div>

            <!-- ITEM 6 -->
            <div class="group relative overflow-hidden rounded-[2rem] border border-gray-100 bg-white shadow-sm hover:shadow-2xl transition-all duration-500 break-inside-avoid">
                <div class="relative h-[300px] w-full overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1603398938378-e54eab446dde?q=80&w=1200&auto=format&fit=crop"
                         class="h-full w-full object-cover group-hover:scale-110 transition duration-700 ease-in-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-navy/90 via-navy/40 to-transparent opacity-80 group-hover:opacity-100 transition-opacity duration-500"></div>
                </div>

                <div class="absolute top-6 right-6 px-4 py-1.5 bg-white/20 backdrop-blur-md border border-white/30 rounded-full">
                    <span class="text-white text-xs font-bold uppercase tracking-wider">Teamwork</span>
                </div>

                <div class="absolute bottom-0 left-0 w-full p-8 translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                    <h3 class="text-2xl font-heading font-bold text-white mb-2">
                        Koordinasi Tim
                    </h3>
                    <div class="w-12 h-1 bg-primary rounded-full mb-4 opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100"></div>
                    <p class="text-gray-200 text-sm leading-relaxed opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-200">
                        Diskusi dan pengarahan singkat sebelum memulai operasi medis skala besar.
                    </p>
                </div>
            </div>

        </div>

    </div>

</section>

<!-- INFO SECTION -->
<section class="py-24 bg-white relative overflow-hidden border-t border-gray-100">
    <div class="max-w-4xl mx-auto px-6 text-center relative z-10">
        <h2 class="text-3xl md:text-4xl font-heading font-bold text-navy mb-6">Dokumentasi Lebih Lengkap?</h2>
        <p class="text-slate-600 text-lg mb-10 max-w-2xl mx-auto">Untuk melihat ribuan dokumentasi dan aktivitas seru kami lainnya secara real-time, bergabunglah dengan komunitas Discord kami.</p>
        <a href="#" class="inline-flex items-center justify-center px-8 py-3 bg-white border-2 border-gray-200 hover:border-primary hover:text-primary text-navy font-bold rounded-xl transition-all">
            Join Discord Komunitas
        </a>
    </div>
</section>


@endsection
