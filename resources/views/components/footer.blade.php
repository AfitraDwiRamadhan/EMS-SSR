<!-- FOOTER -->
<footer class="relative bg-navy border-t border-white/10 overflow-hidden">

    <!-- Glow -->
    <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-[600px] h-[600px] bg-primary/10 blur-3xl rounded-full"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-6 py-20">

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">

            <!-- Brand -->
            <div>

                <div class="flex items-center gap-4">

                    <img src="{{ asset('images/logo.png') }}"
                         alt="EMS Logo"
                         class="w-14 h-14 object-contain">

                    <div>

                        <h3 class="text-2xl font-heading font-bold text-primary">
                            EMS SUNSHYNE
                        </h3>

                        <p class="text-sm text-gray-400">
                            Professional EMS Roleplay Experience
                        </p>

                    </div>

                </div>

                <p class="mt-6 text-gray-300 leading-relaxed">

                    EMS SUNSHYNE merupakan organisasi Emergency Medical Services
                    roleplay dengan pengalaman medis modern, immersive,
                    dan profesional.

                </p>

            </div>

            <!-- Navigation -->
            <div>

                <h3 class="text-white font-heading text-xl font-bold">
                    Navigation
                </h3>

                <ul class="mt-6 space-y-4">

                    <li>
                        <a href="/"
                           class="text-gray-400 hover:text-primary transition">
                            Home
                        </a>
                    </li>

                    <li>
                        <a href="/dokumentasi"
                           class="text-gray-400 hover:text-primary transition">
                            Dokumentasi
                        </a>
                    </li>

                    <li>
                        <a href="/tenaga-medis"
                           class="text-gray-400 hover:text-primary transition">
                            Struktur EMS
                        </a>
                    </li>

                    <li>
                        <a href="/tenaga-medis"
                           class="text-gray-400 hover:text-primary transition">
                            Tenaga Medis
                        </a>
                    </li>

                </ul>

            </div>

            <!-- EMS Services -->
            <div>

                <h3 class="text-white font-heading text-xl font-bold">
                    Layanan Kami
                </h3>

                <ul class="mt-6 space-y-4">

                    <li>
                        <button onclick="document.getElementById('modal-farmasi').classList.remove('hidden'); document.getElementById('modal-farmasi').classList.add('flex');" class="text-gray-400 hover:text-primary transition text-left">
                            Pesan Obat (Farmasi)
                        </button>
                    </li>

                    <li>
                        <button onclick="document.getElementById('modal-appointment').classList.remove('hidden'); document.getElementById('modal-appointment').classList.add('flex');" class="text-gray-400 hover:text-primary transition text-left">
                            Janji Temu Dokter
                        </button>
                    </li>

                    <li>
                        <button onclick="document.getElementById('modal-ems').classList.remove('hidden'); document.getElementById('modal-ems').classList.add('flex');" class="text-gray-400 hover:text-primary transition text-left">
                            Pendaftaran EMS
                        </button>
                    </li>

                    <li>
                        <button onclick="document.getElementById('modal-feedback').classList.remove('hidden'); document.getElementById('modal-feedback').classList.add('flex');" class="text-gray-400 hover:text-primary transition text-left">
                            Kirim Kesan & Pesan
                        </button>
                    </li>

                </ul>

            </div>

            <!-- Contact -->
            <div>

                <h3 class="text-white font-heading text-xl font-bold">
                    Contact
                </h3>

                <ul class="mt-6 space-y-4">

                    <li class="text-gray-400">
                        Discord EMS SUNSHYNE
                    </li>

                    <li class="text-gray-400">
                        EMS Headquarters
                    </li>

                    <li class="text-gray-400">
                        Sunshyne City
                    </li>

                </ul>

            </div>

        </div>

        <!-- Bottom -->
        <div class="mt-16 pt-8 border-t border-white/10 flex flex-col md:flex-row items-center justify-between gap-6">

            <p class="text-gray-500 text-sm">
                © 2026 EMS SUNSHYNE. All Rights Reserved.
            </p>

            <div class="flex items-center gap-6">

                <a href="#"
                   class="text-gray-400 hover:text-primary transition">
                    Discord
                </a>

                <a href="#"
                   class="text-gray-400 hover:text-primary transition">
                    Instagram
                </a>

                <a href="#"
                   class="text-gray-400 hover:text-primary transition">
                    YouTube
                </a>

            </div>

        </div>

    </div>

</footer>