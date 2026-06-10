@extends('layouts.app')

@section('content')

<!-- HEADER SECTION -->
<section class="relative pt-40 pb-20 overflow-hidden">
    
    <!-- Decorative Background Shapes -->
    <div class="absolute top-0 right-1/4 w-[500px] h-[500px] bg-primary/20 blur-[120px] rounded-full mix-blend-multiply animate-blob"></div>
    <div class="absolute top-20 left-1/4 w-[400px] h-[400px] bg-blue-300/30 blur-[120px] rounded-full mix-blend-multiply animate-blob animation-delay-2000"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-6 text-center">

        <div class="inline-flex items-center gap-3 px-5 py-2.5 rounded-full bg-white border border-gray-200 shadow-sm mb-6">
            <div class="flex space-x-1">
                <span class="w-2 h-2 rounded-full bg-primary animate-bounce"></span>
                <span class="w-2 h-2 rounded-full bg-navy animate-bounce" style="animation-delay: 0.1s"></span>
                <span class="w-2 h-2 rounded-full bg-blue-400 animate-bounce" style="animation-delay: 0.2s"></span>
            </div>
            <span class="text-sm font-bold text-navy tracking-widest uppercase">The Lifesavers</span>
        </div>

        <h1 class="text-5xl md:text-7xl font-heading font-extrabold text-navy tracking-tight mb-6">
            Tenaga Medis <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-yellow-400">Terbaik</span>
        </h1>

        <p class="mt-4 text-slate-600 max-w-2xl mx-auto text-lg leading-relaxed font-medium">
            Mengenal lebih dekat para pahlawan medis EMS SUNSHYNE yang berdedikasi untuk memberikan pelayanan dan respon kedaruratan roleplay terbaik di kota.
        </p>

    </div>

</section>

<!-- FILTER SECTION -->
<section class="relative z-20 -mt-6 mb-16">
    <div class="max-w-5xl mx-auto px-6">
        <div class="bg-white/80 backdrop-blur-xl border border-gray-200 rounded-3xl p-4 shadow-xl shadow-navy/5 flex flex-wrap justify-center gap-3 relative">
            
            <button class="px-6 py-2.5 rounded-2xl bg-primary text-white font-bold shadow-md shadow-yellow-500/30 transition-all hover:-translate-y-0.5">
                All Team
            </button>

            <button class="px-6 py-2.5 rounded-2xl bg-gray-50 text-slate-600 font-semibold hover:bg-gray-100 hover:text-navy border border-gray-100 transition-all hover:-translate-y-0.5">
                High Command
            </button>

            <button class="px-6 py-2.5 rounded-2xl bg-gray-50 text-slate-600 font-semibold hover:bg-gray-100 hover:text-navy border border-gray-100 transition-all hover:-translate-y-0.5">
                Dokter Spesialis
            </button>

            <button class="px-6 py-2.5 rounded-2xl bg-gray-50 text-slate-600 font-semibold hover:bg-gray-100 hover:text-navy border border-gray-100 transition-all hover:-translate-y-0.5">
                Dokter Umum
            </button>

            <button class="px-6 py-2.5 rounded-2xl bg-gray-50 text-slate-600 font-semibold hover:bg-gray-100 hover:text-navy border border-gray-100 transition-all hover:-translate-y-0.5">
                Paramedic
            </button>

            <button class="px-6 py-2.5 rounded-2xl bg-gray-50 text-slate-600 font-semibold hover:bg-gray-100 hover:text-navy border border-gray-100 transition-all hover:-translate-y-0.5">
                EMT
            </button>

        </div>
    </div>
</section>

<!-- MEDICAL TEAM GRID -->
<section class="pb-32 relative">

    <div class="max-w-7xl mx-auto px-6">

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">

            <!-- CARD 1: High Command -->
            <div class="group bg-white border border-gray-100 rounded-[2rem] p-6 hover:shadow-2xl hover:border-yellow-200 transition-all duration-300 relative overflow-hidden flex flex-col items-center text-center">
                <div class="absolute top-0 right-0 w-32 h-32 bg-yellow-50 rounded-full blur-3xl -z-10 group-hover:bg-yellow-100 transition-colors"></div>
                
                <div class="relative w-32 h-32 mb-6">
                    <div class="absolute inset-0 rounded-full border-4 border-primary/20 scale-110 group-hover:scale-100 group-hover:border-primary transition-all duration-500"></div>
                    <img src="{{ asset('images/head-ems.jpg') }}" onerror="this.src='https://ui-avatars.com/api/?name=Ethan+Walker&background=EAB308&color=fff'" class="w-full h-full rounded-full object-cover shadow-lg relative z-10" alt="Ethan Walker">
                    <div class="absolute -bottom-2 -right-2 bg-navy text-white w-10 h-10 flex items-center justify-center rounded-full border-4 border-white z-20 shadow-md">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2l2.5 5.5H18l-4.5 4 1.5 6-5.5-3.5L4 17.5l1.5-6L1 7.5h5.5z"></path></svg>
                    </div>
                </div>

                <span class="px-3 py-1 rounded-lg bg-navy/5 text-navy text-xs font-bold uppercase tracking-wider mb-3">
                    Head of EMS
                </span>

                <h3 class="text-2xl font-bold text-navy mb-2">Ethan Walker</h3>
                
                <p class="text-slate-500 text-sm leading-relaxed mb-6 font-medium">
                    Bertanggung jawab penuh atas manajemen operasional dan strategis EMS SUNSHYNE.
                </p>

                <div class="w-full h-px bg-gray-100 mb-6"></div>

                <a href="#" class="inline-flex items-center justify-center w-full py-3 rounded-xl bg-gray-50 text-navy font-semibold group-hover:bg-primary group-hover:text-white transition-colors duration-300">
                    View Profile
                </a>
            </div>

            <!-- CARD 2: Spesialis -->
            <div class="group bg-white border border-gray-100 rounded-[2rem] p-6 hover:shadow-2xl hover:border-blue-200 transition-all duration-300 relative overflow-hidden flex flex-col items-center text-center mt-0 md:mt-8">
                <div class="absolute top-0 right-0 w-32 h-32 bg-blue-50 rounded-full blur-3xl -z-10 group-hover:bg-blue-100 transition-colors"></div>
                
                <div class="relative w-32 h-32 mb-6">
                    <div class="absolute inset-0 rounded-full border-4 border-blue-200 scale-110 group-hover:scale-100 group-hover:border-secondary transition-all duration-500"></div>
                    <img src="{{ asset('images/dokter-spesialis.jpg') }}" onerror="this.src='https://ui-avatars.com/api/?name=Olivia+Bennett&background=3B82F6&color=fff'" class="w-full h-full rounded-full object-cover shadow-lg relative z-10" alt="Olivia Bennett">
                </div>

                <span class="px-3 py-1 rounded-lg bg-blue-50 text-secondary text-xs font-bold uppercase tracking-wider mb-3">
                    Dokter Spesialis Bedah
                </span>

                <h3 class="text-2xl font-bold text-navy mb-2">Olivia Bennett</h3>
                
                <p class="text-slate-500 text-sm leading-relaxed mb-6 font-medium">
                    Spesialis dalam operasi kompleks dan tindakan medis darurat tingkat tinggi.
                </p>

                <div class="w-full h-px bg-gray-100 mb-6"></div>

                <a href="#" class="inline-flex items-center justify-center w-full py-3 rounded-xl bg-gray-50 text-navy font-semibold group-hover:bg-navy group-hover:text-white transition-colors duration-300">
                    View Profile
                </a>
            </div>

            <!-- CARD 3: Dokter Umum -->
            <div class="group bg-white border border-gray-100 rounded-[2rem] p-6 hover:shadow-2xl hover:border-blue-200 transition-all duration-300 relative overflow-hidden flex flex-col items-center text-center">
                <div class="absolute top-0 right-0 w-32 h-32 bg-slate-50 rounded-full blur-3xl -z-10 group-hover:bg-slate-100 transition-colors"></div>
                
                <div class="relative w-32 h-32 mb-6">
                    <div class="absolute inset-0 rounded-full border-4 border-gray-200 scale-110 group-hover:scale-100 group-hover:border-slate-400 transition-all duration-500"></div>
                    <img src="{{ asset('images/dokter-umum.jpg') }}" onerror="this.src='https://ui-avatars.com/api/?name=Daniel+Carter&background=94a3b8&color=fff'" class="w-full h-full rounded-full object-cover shadow-lg relative z-10" alt="Daniel Carter">
                </div>

                <span class="px-3 py-1 rounded-lg bg-slate-100 text-slate-600 text-xs font-bold uppercase tracking-wider mb-3">
                    Dokter Umum
                </span>

                <h3 class="text-2xl font-bold text-navy mb-2">Daniel Carter</h3>
                
                <p class="text-slate-500 text-sm leading-relaxed mb-6 font-medium">
                    Fokus pada konsultasi kesehatan harian, pemeriksaan rutin, dan peresepan obat.
                </p>

                <div class="w-full h-px bg-gray-100 mb-6"></div>

                <a href="#" class="inline-flex items-center justify-center w-full py-3 rounded-xl bg-gray-50 text-navy font-semibold group-hover:bg-navy group-hover:text-white transition-colors duration-300">
                    View Profile
                </a>
            </div>

            <!-- CARD 4: Paramedic -->
            <div class="group bg-white border border-gray-100 rounded-[2rem] p-6 hover:shadow-2xl hover:border-blue-200 transition-all duration-300 relative overflow-hidden flex flex-col items-center text-center md:mt-8">
                <div class="absolute top-0 right-0 w-32 h-32 bg-slate-50 rounded-full blur-3xl -z-10 group-hover:bg-slate-100 transition-colors"></div>
                
                <div class="relative w-32 h-32 mb-6">
                    <div class="absolute inset-0 rounded-full border-4 border-gray-200 scale-110 group-hover:scale-100 group-hover:border-slate-400 transition-all duration-500"></div>
                    <img src="{{ asset('images/paramedic.jpg') }}" onerror="this.src='https://ui-avatars.com/api/?name=Sophia+Miller&background=94a3b8&color=fff'" class="w-full h-full rounded-full object-cover shadow-lg relative z-10" alt="Sophia Miller">
                </div>

                <span class="px-3 py-1 rounded-lg bg-slate-100 text-slate-600 text-xs font-bold uppercase tracking-wider mb-3">
                    Paramedic
                </span>

                <h3 class="text-2xl font-bold text-navy mb-2">Sophia Miller</h3>
                
                <p class="text-slate-500 text-sm leading-relaxed mb-6 font-medium">
                    Ahli penanganan darurat lapangan dengan kecepatan dan ketepatan tinggi.
                </p>

                <div class="w-full h-px bg-gray-100 mb-6"></div>

                <a href="#" class="inline-flex items-center justify-center w-full py-3 rounded-xl bg-gray-50 text-navy font-semibold group-hover:bg-navy group-hover:text-white transition-colors duration-300">
                    View Profile
                </a>
            </div>

            <!-- CARD 5: EMT -->
            <div class="group bg-white border border-gray-100 rounded-[2rem] p-6 hover:shadow-2xl hover:border-blue-200 transition-all duration-300 relative overflow-hidden flex flex-col items-center text-center">
                <div class="absolute top-0 right-0 w-32 h-32 bg-slate-50 rounded-full blur-3xl -z-10 group-hover:bg-slate-100 transition-colors"></div>
                
                <div class="relative w-32 h-32 mb-6">
                    <div class="absolute inset-0 rounded-full border-4 border-gray-200 scale-110 group-hover:scale-100 group-hover:border-slate-400 transition-all duration-500"></div>
                    <img src="{{ asset('images/emt.jpg') }}" onerror="this.src='https://ui-avatars.com/api/?name=Nathan+Reeves&background=94a3b8&color=fff'" class="w-full h-full rounded-full object-cover shadow-lg relative z-10" alt="Nathan Reeves">
                </div>

                <span class="px-3 py-1 rounded-lg bg-slate-100 text-slate-600 text-xs font-bold uppercase tracking-wider mb-3">
                    EMT
                </span>

                <h3 class="text-2xl font-bold text-navy mb-2">Nathan Reeves</h3>
                
                <p class="text-slate-500 text-sm leading-relaxed mb-6 font-medium">
                    Responden pertama untuk situasi darurat dan evakuasi pasien ke rumah sakit.
                </p>

                <div class="w-full h-px bg-gray-100 mb-6"></div>

                <a href="#" class="inline-flex items-center justify-center w-full py-3 rounded-xl bg-gray-50 text-navy font-semibold group-hover:bg-navy group-hover:text-white transition-colors duration-300">
                    View Profile
                </a>
            </div>

            <!-- CARD 6: Trainee -->
            <div class="group bg-white border border-gray-100 rounded-[2rem] p-6 hover:shadow-2xl hover:border-blue-200 transition-all duration-300 relative overflow-hidden flex flex-col items-center text-center md:mt-8">
                <div class="absolute top-0 right-0 w-32 h-32 bg-slate-50 rounded-full blur-3xl -z-10 group-hover:bg-slate-100 transition-colors"></div>
                
                <div class="relative w-32 h-32 mb-6">
                    <div class="absolute inset-0 rounded-full border-4 border-gray-200 scale-110 group-hover:scale-100 group-hover:border-slate-400 transition-all duration-500"></div>
                    <img src="{{ asset('images/trainee.jpg') }}" onerror="this.src='https://ui-avatars.com/api/?name=Liam+Oconnell&background=94a3b8&color=fff'" class="w-full h-full rounded-full object-cover shadow-lg relative z-10" alt="Liam O'Connell">
                </div>

                <span class="px-3 py-1 rounded-lg bg-slate-100 text-slate-600 text-xs font-bold uppercase tracking-wider mb-3">
                    Trainee
                </span>

                <h3 class="text-2xl font-bold text-navy mb-2">Liam O'Connell</h3>
                
                <p class="text-slate-500 text-sm leading-relaxed mb-6 font-medium">
                    Anggota baru yang sedang menjalani pendidikan lapangan medis tingkat dasar.
                </p>

                <div class="w-full h-px bg-gray-100 mb-6"></div>

                <a href="#" class="inline-flex items-center justify-center w-full py-3 rounded-xl bg-gray-50 text-navy font-semibold group-hover:bg-navy group-hover:text-white transition-colors duration-300">
                    View Profile
                </a>
            </div>

        </div>

    </div>

</section>

<!-- BOTTOM CTA SECTION -->
<section class="py-24 bg-navy relative overflow-hidden">
    <div class="absolute inset-0 opacity-10 bg-[url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0IiBoZWlnaHQ9IjQiPgo8cmVjdCB3aWR0aD0iNCIgaGVpZ2h0PSI0IiBmaWxsPSIjZmZmIi8+CjxyZWN0IHdpZHRoPSIxIiBoZWlnaHQ9IjEiIGZpbGw9IiMwMDAiLz4KPC9zdmc+')]"></div>
    <div class="max-w-4xl mx-auto px-6 text-center relative z-10">
        <h2 class="text-4xl md:text-5xl font-heading font-bold text-white mb-6">Ingin Menjadi Bagian Dari Kami?</h2>
        <p class="text-gray-300 text-lg mb-10 max-w-2xl mx-auto">EMS SUNSHYNE selalu membuka pintu untuk individu yang memiliki semangat menolong dan dedikasi tinggi dalam dunia medis roleplay.</p>
        <button onclick="document.getElementById('modal-ems').classList.remove('hidden'); document.getElementById('modal-ems').classList.add('flex');" class="inline-flex items-center justify-center px-10 py-4 bg-primary hover:bg-yellow-600 text-white font-bold rounded-2xl shadow-xl shadow-yellow-500/20 transition-all hover:-translate-y-1 text-lg">
            Daftar EMS Sekarang
        </button>
    </div>
</section>

@endsection