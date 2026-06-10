@extends('layouts.app')

@section('content')

<!-- HERO SECTION - FRESH & CENTERED -->
<section class="relative min-h-[90vh] flex flex-col items-center justify-center pt-32 pb-20 px-6 overflow-hidden">
    
    <!-- Abstract Background Elements -->
    <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-primary/20 rounded-full mix-blend-multiply filter blur-[128px] animate-blob"></div>
    <div class="absolute top-1/3 right-1/4 w-96 h-96 bg-blue-300/30 rounded-full mix-blend-multiply filter blur-[128px] animate-blob animation-delay-2000"></div>
    <div class="absolute -bottom-8 left-1/3 w-96 h-96 bg-yellow-200/40 rounded-full mix-blend-multiply filter blur-[128px] animate-blob animation-delay-4000"></div>

    <div class="relative z-10 text-center max-w-5xl mx-auto flex flex-col items-center">
        
        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/60 border border-primary/20 backdrop-blur-md mb-8 shadow-sm">
            <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
            <span class="text-sm font-semibold text-navy tracking-wide">Pendaftaran Batch {{ $activeBatch->name ?? 'Terbaru' }} {{ isset($activeBatch) ? 'Dibuka' : 'Tutup' }}</span>
        </div>

        <h1 class="text-6xl md:text-8xl font-heading font-extrabold text-navy tracking-tight leading-[1.1] mb-6 drop-shadow-sm">
            We Bring <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-yellow-400">Sunshyne</span><br> To Your Life
        </h1>

        <p class="text-xl text-slate-600 mb-12 max-w-2xl leading-relaxed font-medium">
            Pengalaman roleplay medis terbaik di kota. Fasilitas modern, tim profesional, dan pelayanan cepat tanggap untuk setiap warga.
        </p>

        <!-- QUICK ACTIONS GRID -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 w-full max-w-5xl">
            
            <button onclick="document.getElementById('modal-ems').classList.remove('hidden'); document.getElementById('modal-ems').classList.add('flex');" 
                    class="group relative p-8 rounded-3xl bg-white border border-yellow-200 shadow-xl hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 text-left overflow-hidden cursor-pointer block">
                <div class="absolute top-0 right-0 w-32 h-32 bg-primary/10 rounded-bl-[100px] -z-10 group-hover:bg-primary/20 transition-colors"></div>
                <div class="w-14 h-14 rounded-2xl bg-primary text-white flex items-center justify-center mb-6 shadow-lg shadow-yellow-500/40 group-hover:scale-110 transition-transform">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                </div>
                <h3 class="text-2xl font-bold text-navy mb-2">Join EMS</h3>
                <p class="text-slate-500 text-sm font-medium">Jadilah pahlawan medis di kota ini.</p>
            </button>

            <button onclick="document.getElementById('modal-appointment').classList.remove('hidden'); document.getElementById('modal-appointment').classList.add('flex');" 
                    class="group relative p-8 rounded-3xl bg-navy border border-navy shadow-xl hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 text-left overflow-hidden cursor-pointer block">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/5 rounded-bl-[100px] -z-10 group-hover:bg-white/10 transition-colors"></div>
                <div class="w-14 h-14 rounded-2xl bg-white/10 text-white flex items-center justify-center mb-6 backdrop-blur-sm group-hover:scale-110 transition-transform">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <h3 class="text-2xl font-bold text-white mb-2">Janji Temu</h3>
                <p class="text-gray-300 text-sm font-medium">Konsultasi dengan dokter ahli kami.</p>
            </button>

            <button onclick="document.getElementById('modal-farmasi').classList.remove('hidden'); document.getElementById('modal-farmasi').classList.add('flex');" 
                    class="group relative p-8 rounded-3xl bg-white border border-gray-200 shadow-xl hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 text-left overflow-hidden cursor-pointer block">
                <div class="absolute top-0 right-0 w-32 h-32 bg-gray-50 rounded-bl-[100px] -z-10 group-hover:bg-gray-100 transition-colors"></div>
                <div class="w-14 h-14 rounded-2xl bg-gray-100 text-navy flex items-center justify-center mb-6 group-hover:scale-110 transition-transform border border-gray-200">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                </div>
                <h3 class="text-2xl font-bold text-navy mb-2">Pesan Obat</h3>
                <p class="text-slate-500 text-sm font-medium">Layanan farmasi cepat dan aman.</p>
            </button>

            <button onclick="document.getElementById('modal-feedback').classList.remove('hidden'); document.getElementById('modal-feedback').classList.add('flex');" 
                    class="group relative p-8 rounded-3xl bg-primary border border-yellow-500 shadow-xl hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 text-left overflow-hidden cursor-pointer block">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-bl-[100px] -z-10 group-hover:bg-white/20 transition-colors"></div>
                <div class="w-14 h-14 rounded-2xl bg-white/20 text-white flex items-center justify-center mb-6 group-hover:scale-110 transition-transform border border-white/20 backdrop-blur-sm">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path></svg>
                </div>
                <h3 class="text-2xl font-bold text-white mb-2">Feedback</h3>
                <p class="text-yellow-100 text-sm font-medium">Berikan kesan & pesan Anda.</p>
            </button>

        </div>
    </div>
</section>

<!-- DARK BANNER SECTION -->
<section class="py-20 bg-navy relative overflow-hidden">
    <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#EAB308 1px, transparent 1px); background-size: 32px 32px;"></div>
    
    <div class="max-w-7xl mx-auto px-6 relative z-10">
        <div class="flex flex-col md:flex-row items-center justify-between gap-12">
            <div class="md:w-1/2">
                <h2 class="text-4xl md:text-5xl font-heading font-bold text-white mb-6">Medical Excellence in Roleplay</h2>
                <p class="text-gray-300 text-lg leading-relaxed mb-8">
                    Organisasi EMS yang didedikasikan untuk membawa realisme dan profesionalisme dalam dunia medis roleplay. Kami menjunjung tinggi integritas, kecepatan, dan ketepatan penanganan.
                </p>
                <div class="flex items-center gap-8">
                    <div>
                        <div class="text-4xl font-bold text-primary mb-1">48+</div>
                        <div class="text-gray-400 text-sm uppercase tracking-wider font-semibold">Tenaga Medis</div>
                    </div>
                    <div class="w-px h-12 bg-white/20"></div>
                    <div>
                        <div class="text-4xl font-bold text-primary mb-1">24/7</div>
                        <div class="text-gray-400 text-sm uppercase tracking-wider font-semibold">Active Duty</div>
                    </div>
                    <div class="w-px h-12 bg-white/20"></div>
                    <div>
                        <div class="text-4xl font-bold text-primary mb-1">320+</div>
                        <div class="text-gray-400 text-sm uppercase tracking-wider font-semibold">Pasien Selamat</div>
                    </div>
                </div>
            </div>
            
            <div class="md:w-1/2 flex justify-center">
                <div class="relative">
                    <div class="absolute inset-0 bg-primary rounded-full blur-[80px] opacity-30"></div>
                    <img src="{{ asset('images/logo.png') }}" class="relative w-80 h-80 object-contain drop-shadow-[0_0_40px_rgba(255,255,255,0.1)]" alt="EMS Logo">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FRESH STRUCTURE GRID -->
<section class="py-32 relative">
    <div class="max-w-7xl mx-auto px-6">
        
        <div class="text-center mb-20">
            <span class="text-primary font-bold tracking-widest uppercase text-sm mb-2 block">Our Core</span>
            <h2 class="text-4xl md:text-5xl font-heading font-bold text-navy">Struktur Komando</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <!-- High Command Card -->
            <div class="col-span-1 md:col-span-2 lg:col-span-3 bg-white rounded-[2rem] p-8 shadow-xl border border-gray-100 flex flex-col md:flex-row items-center gap-8 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-64 h-64 bg-yellow-50 rounded-full blur-[80px] -z-10"></div>
                <img src="{{ asset('images/head-ems.jpg') }}" onerror="this.src='https://ui-avatars.com/api/?name=Head+EMS&background=EAB308&color=fff&size=200'" class="w-32 h-32 rounded-2xl object-cover shadow-lg border-4 border-white rotate-3" alt="Head EMS">
                <div>
                    <span class="inline-block px-3 py-1 bg-navy text-white text-xs font-bold uppercase tracking-wider rounded-lg mb-3">High Command</span>
                    <h3 class="text-3xl font-bold text-navy mb-1">Head of EMS</h3>
                    <p class="text-slate-500 font-medium text-lg">Memimpin seluruh operasional dan strategis medis kota.</p>
                </div>
            </div>

            <!-- Command Staff -->
            <div class="bg-white rounded-[2rem] p-8 shadow-xl border border-gray-100 hover:border-primary/30 transition-colors">
                <img src="{{ asset('images/deputy-ems.jpg') }}" onerror="this.src='https://ui-avatars.com/api/?name=Deputy+EMS&background=1E3A8A&color=fff&size=150'" class="w-20 h-20 rounded-2xl object-cover shadow-md mb-6" alt="Deputy">
                <h3 class="text-xl font-bold text-navy">Deputy of EMS</h3>
                <p class="text-slate-500 text-sm mt-2">Wakil komando yang mengawasi kedisiplinan dan unit kerja.</p>
            </div>

            <div class="bg-white rounded-[2rem] p-8 shadow-xl border border-gray-100 hover:border-primary/30 transition-colors">
                <img src="{{ asset('images/hrd.jpg') }}" onerror="this.src='https://ui-avatars.com/api/?name=Sekre+EMS&background=1E3A8A&color=fff&size=150'" class="w-20 h-20 rounded-2xl object-cover shadow-md mb-6" alt="Sekretaris">
                <h3 class="text-xl font-bold text-navy">Sekretaris</h3>
                <p class="text-slate-500 text-sm mt-2">Mengelola administrasi, pendaftaran, dan data internal EMS.</p>
            </div>

            <div class="bg-white rounded-[2rem] p-8 shadow-xl border border-gray-100 hover:border-primary/30 transition-colors">
                <img src="{{ asset('images/head-pharmacy.jpg') }}" onerror="this.src='https://ui-avatars.com/api/?name=Head+Pharmacy&background=1E3A8A&color=fff&size=150'" class="w-20 h-20 rounded-2xl object-cover shadow-md mb-6" alt="Pharmacy">
                <h3 class="text-xl font-bold text-navy">Head of Pharmacy</h3>
                <p class="text-slate-500 text-sm mt-2">Mengatur logistik obat-obatan dan suplai medis rumah sakit.</p>
            </div>

        </div>

    </div>
</section>


@endsection
