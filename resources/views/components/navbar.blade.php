<nav class="fixed top-0 left-0 w-full z-50 backdrop-blur-xl bg-navy/95 border-b border-white/10 shadow-lg">

    <div class="max-w-7xl mx-auto px-6">

        <div class="flex items-center justify-between h-24">

            <!-- LOGO -->
            <a href="/"
               class="flex items-center gap-4">

                <img src="{{ asset('images/logo.png') }}"
                     class="w-20 h-20 object-contain">

                <div>

                    <h1 class="text-2xl font-heading font-bold text-primary">
                        EMS SUNSHYNE
                    </h1>

                    <p class="text-sm text-gray-400 hidden md:block">
                        Professional EMS Roleplay Experience
                    </p>

                </div>

            </a>

            <!-- DESKTOP MENU -->
            <div class="hidden lg:flex items-center gap-8">

                <a href="/"
                class="{{ request()->is('/') ? 'text-primary' : 'text-gray-300' }} hover:text-primary transition font-medium">
                    Home
                </a>

                <a href="/tenaga-medis"
                   class="{{ request()->is('tenaga-medis') ? 'text-primary' : 'text-gray-300' }} hover:text-primary transition font-medium">
                    Tenaga Medis
                </a>

                <a href="/dokumentasi"
                   class="{{ request()->is('dokumentasi') ? 'text-primary' : 'text-gray-300' }} hover:text-primary transition font-medium">
                    Dokumentasi
                </a>

                <button onclick="document.getElementById('modal-farmasi').classList.remove('hidden'); document.getElementById('modal-farmasi').classList.add('flex');"
                   class="text-gray-300 hover:text-primary transition font-medium cursor-pointer">
                    Pesan Obat
                </button>

                <button onclick="document.getElementById('modal-appointment').classList.remove('hidden'); document.getElementById('modal-appointment').classList.add('flex');"
                   class="text-gray-300 hover:text-primary transition font-medium cursor-pointer">
                    Janji Temu
                </button>

            </div>

            <!-- DESKTOP BUTTONS -->
            <div class="hidden lg:flex items-center gap-3">
            
               <button onclick="document.getElementById('modal-ems').classList.remove('hidden'); document.getElementById('modal-ems').classList.add('flex');"
                   class="inline-flex bg-primary hover:bg-yellow-600 transition px-6 py-3 rounded-2xl text-white font-bold shadow-lg shadow-yellow-500/30">
                    Daftar EMS
                </button>

                <a href="/login"
                   class="inline-flex border border-white/20 hover:bg-white/10 transition px-6 py-3 rounded-2xl text-white font-semibold">
                    Login
                </a>
               
            </div>

            <!-- MOBILE BUTTON -->
            <button id="mobile-menu-button"
                    class="lg:hidden flex items-center justify-center w-12 h-12 rounded-2xl bg-white/10 border border-white/20 text-white">

                ☰

            </button>

        </div>

    </div>

</nav>

<!-- MOBILE MENU -->
<div id="mobile-menu"
     class="fixed top-0 right-[-100%] w-[320px] h-screen bg-white z-[999] border-l border-gray-200 transition-all duration-500 shadow-2xl">

    <!-- HEADER -->
    <div class="flex items-center justify-between p-6 border-b border-gray-200">

        <div>

            <h2 class="text-2xl font-heading font-bold text-navy">
                Menu
            </h2>

            <p class="text-sm text-gray-500">
                EMS SUNSHYNE
            </p>

        </div>

        <button id="close-mobile-menu"
                class="w-12 h-12 rounded-2xl bg-gray-50 border border-gray-200 text-slate-800">

            ✕

        </button>

    </div>

    <!-- MENU -->
    <div class="p-6 flex flex-col gap-4">

       <a href="/"
        class="{{ request()->is('/') ? 'border-primary text-primary' : 'border-gray-200 text-slate-700' }} px-6 py-4 rounded-2xl bg-white border hover:border-primary transition font-medium">
            Home
        </a>

        <a href="/tenaga-medis"
           class="{{ request()->is('tenaga-medis') ? 'border-primary text-primary' : 'border-gray-200 text-slate-700' }} px-6 py-4 rounded-2xl bg-white border hover:border-primary transition font-medium">
            Tenaga Medis
        </a>

        <a href="/dokumentasi"
           class="{{ request()->is('dokumentasi') ? 'border-primary text-primary' : 'border-gray-200 text-slate-700' }} px-6 py-4 rounded-2xl bg-white border hover:border-primary transition font-medium">
            Dokumentasi
        </a>

        <button onclick="document.getElementById('modal-farmasi').classList.remove('hidden'); document.getElementById('modal-farmasi').classList.add('flex'); document.getElementById('close-mobile-menu').click();"
           class="border-gray-200 text-slate-700 px-6 py-4 rounded-2xl bg-white border hover:border-primary transition font-medium text-left">
            Pesan Obat
        </button>

        <button onclick="document.getElementById('modal-appointment').classList.remove('hidden'); document.getElementById('modal-appointment').classList.add('flex'); document.getElementById('close-mobile-menu').click();"
           class="border-gray-200 text-slate-700 px-6 py-4 rounded-2xl bg-white border hover:border-primary transition font-medium text-left">
            Janji Temu Dokter
        </button>

        <button onclick="document.getElementById('modal-ems').classList.remove('hidden'); document.getElementById('modal-ems').classList.add('flex'); document.getElementById('close-mobile-menu').click();"
           class="border-gray-200 text-slate-700 px-6 py-4 rounded-2xl bg-white border hover:border-primary transition font-medium text-left">
            Daftar EMS
        </button>

        <a href="/login"
           class="{{ request()->is('login') ? 'border-primary text-primary' : 'border-gray-200 text-slate-700' }} px-6 py-4 rounded-2xl bg-gray-50 border hover:border-primary transition mt-4 font-bold text-center">
            Login Management
        </a>

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const closeMobileMenuButton = document.getElementById('close-mobile-menu');
        const mobileMenu = document.getElementById('mobile-menu');

        mobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.replace('right-[-100%]', 'right-0');
        });

        closeMobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.replace('right-0', 'right-[-100%]');
        });
    });
</script>