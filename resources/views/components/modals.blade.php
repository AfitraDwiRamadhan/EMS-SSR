@php
    $activeBatch = \App\Models\EmsRegistrationBatch::where('is_active', true)->first();
@endphp

<!-- ==============================================
     SPA MODALS
=================================================== -->

<!-- 1. MODAL FARMASI (PESAN OBAT) -->
<div id="modal-farmasi" class="fixed inset-0 z-[100] hidden items-center justify-center bg-navy/70 backdrop-blur-sm px-4">
    <div class="w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-[32px] border border-gray-200 bg-white p-8 shadow-2xl relative">
        <button onclick="document.getElementById('modal-farmasi').classList.add('hidden'); document.getElementById('modal-farmasi').classList.remove('flex');" 
                class="absolute top-6 right-6 rounded-full bg-gray-100 p-2 text-slate-600 hover:bg-gray-200 transition">
            ✕
        </button>
        
        <div class="flex items-start justify-between gap-6">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.24em] text-primary">Pharmacy</p>
                <h2 class="mt-3 text-3xl font-bold text-navy">Pesan Obat</h2>
                <p class="mt-2 text-sm text-slate-500">Harga paket: <span class="font-semibold text-primary">$700 / paket</span></p>
            </div>
        </div>

        <form id="medicineOrderForm" action="{{ route('medicine.order') }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-5">
            @csrf
            <div>
                <label class="mb-2 block text-sm font-semibold text-navy">Jenis Pemesan</label>
                <select id="orderType" name="order_type" required class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3 text-slate-800 focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none transition">
                    <option value="warga" data-max="1" {{ old('order_type') == 'warga' ? 'selected' : '' }}>Warga (maks 1 paket/2 hari, isi 7 bandage)</option>
                    <option value="instansi" data-max="4" {{ old('order_type') == 'instansi' ? 'selected' : '' }}>Instansi (maks 4 paket/hari)</option>
                </select>
                @error('order_type')<p class="mt-2 text-sm text-red-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-navy">Nama IC</label>
                <input type="text" id="namaIc" name="ic_name" value="{{ old('ic_name') }}" required placeholder="Masukkan nama IC" class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3 text-slate-800 focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none transition">
                @error('ic_name')<p class="mt-2 text-sm text-red-500">{{ $message }}</p>@enderror
            </div>

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-semibold text-navy">Jumlah Paket</label>
                    <input type="number" id="quantity" name="quantity" min="1" required value="{{ old('quantity', 1) }}" class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3 text-slate-800 focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none transition">
                    @error('quantity')<p class="mt-2 text-sm text-red-500">{{ $message }}</p>@enderror
                    <p id="limitNote" class="mt-2 text-xs text-slate-500">Maksimal 1 paket per 2 hari untuk warga.</p>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-navy">Foto KTP</label>
                    <input type="file" id="ktpFile" name="ktp_photo" accept="image/*" required class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3 text-slate-800 file:mr-3 file:rounded-xl file:border-0 file:bg-navy file:text-white file:px-3 file:py-2 file:font-semibold focus:border-primary focus:outline-none">
                    @error('ktp_photo')<p class="mt-2 text-sm text-red-500">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="rounded-2xl bg-gray-50 border border-gray-200 p-4">
                <div class="flex items-center justify-between text-slate-600">
                    <span>Harga per paket</span>
                    <span class="font-semibold text-navy">$700</span>
                </div>
                <div class="mt-3 flex items-center justify-between text-lg font-bold text-navy">
                    <span>Total Harga</span>
                    <span id="totalPrice" class="text-primary">$700</span>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4">
                <button type="button" onclick="document.getElementById('modal-farmasi').classList.add('hidden'); document.getElementById('modal-farmasi').classList.remove('flex');" class="rounded-2xl border border-gray-300 px-5 py-3 text-slate-700 hover:bg-gray-100 transition">Batal</button>
                <button type="submit" class="rounded-2xl bg-primary px-5 py-3 font-semibold text-white hover:bg-yellow-600 transition shadow-lg shadow-yellow-500/30">Konfirmasi Pesan</button>
            </div>
        </form>
    </div>
</div>

<!-- 2. MODAL JANJI TEMU DOKTER -->
<div id="modal-appointment" class="fixed inset-0 z-[100] hidden items-center justify-center bg-navy/70 backdrop-blur-sm px-4">
    <div class="w-full max-w-3xl max-h-[90vh] overflow-y-auto rounded-[32px] border border-gray-200 bg-white p-8 shadow-2xl relative">
        <button onclick="document.getElementById('modal-appointment').classList.add('hidden'); document.getElementById('modal-appointment').classList.remove('flex');" 
                class="absolute top-6 right-6 rounded-full bg-gray-100 p-2 text-slate-600 hover:bg-gray-200 transition">
            ✕
        </button>
        
        <div class="text-center mb-8">
            <span class="text-primary uppercase tracking-widest font-semibold text-sm">Appointment Form</span>
            <h2 class="mt-2 text-3xl font-heading font-bold text-navy">Janji Temu Dokter</h2>
        </div>

        <form action="{{ route('doctor.appointment') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-navy font-semibold mb-2 text-sm">Nama IC Pasien</label>
                    <input type="text" name="patient_name" value="{{ old('patient_name') }}" placeholder="Masukkan nama pasien" class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                    @error('patient_name')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-navy font-semibold mb-2 text-sm">Nomor Telepon</label>
                    <input type="text" name="phone_number" value="{{ old('phone_number') }}" placeholder="Masukkan nomor telepon" class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                    @error('phone_number')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-navy font-semibold mb-2 text-sm">Pilih Dokter</label>
                    <select name="doctor_type" class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                        <option value="Dokter Umum" {{ old('doctor_type') == 'Dokter Umum' ? 'selected' : '' }}>Dokter Umum</option>
                        <option value="Dokter Spesialis" {{ old('doctor_type') == 'Dokter Spesialis' ? 'selected' : '' }}>Dokter Spesialis</option>
                        <option value="Paramedic" {{ old('doctor_type') == 'Paramedic' ? 'selected' : '' }}>Paramedic</option>
                    </select>
                    @error('doctor_type')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-navy font-semibold mb-2 text-sm">Pilih Spesialisasi</label>
                    <select name="specialization" class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                        <option value="Kandungan" {{ old('specialization') == 'Kandungan' ? 'selected' : '' }}>Kandungan</option>
                        <option value="Bedah" {{ old('specialization') == 'Bedah' ? 'selected' : '' }}>Bedah</option>
                        <option value="Psikiater" {{ old('specialization') == 'Psikiater' ? 'selected' : '' }}>Psikiater</option>
                    </select>
                    @error('specialization')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-navy font-semibold mb-2 text-sm">Tanggal Appointment</label>
                    <input type="date" name="appointment_date" value="{{ old('appointment_date') }}" class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                    @error('appointment_date')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-navy font-semibold mb-2 text-sm">Foto KTP</label>
                    <input type="file" name="ktp_photo" accept="image/*" class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-slate-800 file:mr-4 file:rounded-xl file:border-0 file:bg-navy file:text-white file:px-4 file:py-2 file:font-semibold focus:outline-none">
                    @error('ktp_photo')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label class="block text-navy font-semibold mb-2 text-sm">Username Discord</label>
                <input type="text" name="discord_username" value="{{ old('discord_username') }}" placeholder="Masukkan username Discord" class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                @error('discord_username')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-navy font-semibold mb-2 text-sm">Keluhan Pasien</label>
                <textarea rows="4" name="complaint" placeholder="Masukkan keluhan pasien..." class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">{{ old('complaint') }}</textarea>
                @error('complaint')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full bg-navy hover:bg-blue-900 transition px-8 py-4 rounded-2xl text-white font-semibold shadow-lg">
                    Buat Appointment
                </button>
            </div>
        </form>
    </div>
</div>

<!-- 3. MODAL PENDAFTARAN EMS -->
<div id="modal-ems" class="fixed inset-0 z-[100] hidden items-center justify-center bg-navy/70 backdrop-blur-sm px-4">
    <div class="w-full max-w-4xl max-h-[90vh] overflow-y-auto rounded-[32px] border border-gray-200 bg-white p-8 md:p-10 shadow-2xl relative">
        <button onclick="document.getElementById('modal-ems').classList.add('hidden'); document.getElementById('modal-ems').classList.remove('flex');" 
                class="absolute top-6 right-6 rounded-full bg-gray-100 p-2 text-slate-600 hover:bg-gray-200 transition">
            ✕
        </button>

        @if(isset($activeBatch))
        <div class="text-center mb-8">
            <span class="text-primary uppercase tracking-widest font-semibold text-sm">Recruitment - {{ $activeBatch->name }}</span>
            <h2 class="mt-2 text-3xl md:text-4xl font-heading font-bold text-navy">Pendaftaran EMS</h2>
            <p class="mt-2 text-slate-500 text-sm max-w-xl mx-auto">Isi formulir berikut untuk melakukan pendaftaran sebagai anggota EMS SUNSHYNE.</p>
        </div>

        <form action="{{ route('ems.register') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-navy font-semibold mb-2 text-sm">Nama Lengkap</label>
                    <input type="text" name="full_name" value="{{ old('full_name') }}" required placeholder="Masukkan nama lengkap" class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                    @error('full_name')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-navy font-semibold mb-2 text-sm">Umur</label>
                    <input type="number" name="age" value="{{ old('age') }}" required placeholder="Masukkan umur" class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                    @error('age')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-navy font-semibold mb-2 text-sm">Discord</label>
                    <input type="text" name="discord" value="{{ old('discord') }}" required placeholder="Masukkan username Discord" class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                    @error('discord')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-navy font-semibold mb-2 text-sm">Username Roblox</label>
                    <input type="text" name="roblox_username" value="{{ old('roblox_username') }}" required placeholder="Masukkan username Roblox" class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                    @error('roblox_username')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label class="block text-navy font-semibold mb-2 text-sm">Foto KTP</label>
                <input type="file" name="ktp_image" required accept="image/*" class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-slate-800 file:mr-4 file:rounded-xl file:border-0 file:bg-primary file:px-4 file:py-2 file:text-white file:font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                @error('ktp_image')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-navy font-semibold mb-2 text-sm">Visi dan Misi</label>
                    <textarea rows="4" name="vision_mission" required placeholder="Visi & Misi bergabung dengan EMS..." class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">{{ old('vision_mission') }}</textarea>
                    @error('vision_mission')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-navy font-semibold mb-2 text-sm">Pengalaman Roleplay</label>
                    <textarea rows="4" name="roleplay_experience" required placeholder="Ceritakan pengalaman roleplay Anda..." class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">{{ old('roleplay_experience') }}</textarea>
                    @error('roleplay_experience')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label class="block text-navy font-semibold mb-2 text-sm">Alasan Bergabung</label>
                <textarea rows="3" name="join_reason" required placeholder="Ceritakan alasan ingin bergabung dengan EMS..." class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">{{ old('join_reason') }}</textarea>
                @error('join_reason')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full bg-primary hover:bg-yellow-600 transition px-8 py-4 rounded-2xl text-white font-bold text-lg shadow-xl shadow-yellow-500/30">
                    Kirim Pendaftaran
                </button>
            </div>
        </form>
        @else
        <div class="text-center py-20">
            <div class="inline-flex h-20 w-20 items-center justify-center rounded-full bg-red-100 text-red-500 mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </div>
            <h2 class="text-3xl font-heading font-bold text-navy">Pendaftaran EMS Sedang Tutup</h2>
            <p class="mt-4 text-slate-500">Silakan pantau informasi lebih lanjut di komunitas Discord kami untuk pembukaan batch selanjutnya.</p>
        </div>
        @endif
    </div>
</div>

<!-- 4. MODAL FEEDBACK (KESAN & PESAN) -->
<div id="modal-feedback" class="fixed inset-0 z-[100] hidden items-center justify-center bg-navy/70 backdrop-blur-sm px-4">
    <div class="w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-[32px] border border-gray-200 bg-white p-8 shadow-2xl relative">
        <button onclick="document.getElementById('modal-feedback').classList.add('hidden'); document.getElementById('modal-feedback').classList.remove('flex');" 
                class="absolute top-6 right-6 rounded-full bg-gray-100 p-2 text-slate-600 hover:bg-gray-200 transition">
            ✕
        </button>

        <div class="text-center mb-8">
            <span class="text-primary uppercase tracking-widest font-semibold text-sm">Public Feedback</span>
            <h2 class="mt-2 text-3xl font-heading font-bold text-navy">Kesan & Pesan EMS</h2>
            <p class="mt-2 text-slate-500 text-sm max-w-xl mx-auto">Berikan kesan, pesan, kritik, ataupun pengalaman roleplay bersama EMS SUNSHYNE.</p>
        </div>

        <form action="{{ route('feedback.store') }}" method="POST" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-navy font-semibold mb-2 text-sm">Nama</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan nama Anda" required class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                    @error('name')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-navy font-semibold mb-2 text-sm">Kategori</label>
                    <select name="category" required class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">
                        <option value="kesan" {{ old('category') == 'kesan' ? 'selected' : '' }}>Kesan</option>
                        <option value="pesan" {{ old('category') == 'pesan' ? 'selected' : '' }}>Pesan</option>
                        <option value="kritik" {{ old('category') == 'kritik' ? 'selected' : '' }}>Kritik</option>
                        <option value="saran" {{ old('category') == 'saran' ? 'selected' : '' }}>Saran</option>
                    </select>
                    @error('category')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label class="block text-navy font-semibold mb-2 text-sm">Isi Pesan</label>
                <textarea rows="5" name="message" required placeholder="Tulis kesan, pesan, kritik, atau saran Anda di sini..." class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition">{{ old('message') }}</textarea>
                @error('message')<p class="mt-1 text-sm text-red-500">{{ $message }}</p>@enderror
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full bg-primary hover:bg-yellow-600 transition px-8 py-4 rounded-2xl text-white font-semibold shadow-lg shadow-yellow-500/30">
                    Kirim Feedback
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Script for Pharmacy Modal Limits
    const orderType = document.getElementById('orderType');
    const quantity = document.getElementById('quantity');
    const limitNote = document.getElementById('limitNote');
    const totalPrice = document.getElementById('totalPrice');
    const PRICE_PER_PACKET = 700;

    const updateLimits = () => {
        if(!orderType) return;
        const selected = orderType.options[orderType.selectedIndex];
        const max = Number(selected.dataset.max);
        quantity.max = max;
        if (Number(quantity.value) > max) {
            quantity.value = max;
        }

        limitNote.textContent = orderType.value === 'warga'
            ? `Maksimal ${max} paket per 2 hari untuk warga.`
            : `Maksimal ${max} paket per hari untuk instansi.`;

        updateTotal();
    };

    const updateTotal = () => {
        if(!quantity || !totalPrice) return;
        const qty = Number(quantity.value) || 0;
        totalPrice.textContent = `$${qty * PRICE_PER_PACKET}`;
    };

    if(orderType) orderType.addEventListener('change', updateLimits);
    if(quantity) quantity.addEventListener('input', updateTotal);

    const medicineForm = document.getElementById('medicineOrderForm');
    if(medicineForm) {
        medicineForm.addEventListener('submit', (event) => {
            const qty = Number(quantity.value) || 0;
            const max = Number(orderType.options[orderType.selectedIndex].dataset.max);

            if (qty > max) {
                event.preventDefault();
                const period = orderType.value === 'warga' ? '2 hari' : 'hari';
                alert(`Jumlah melebihi batas maksimal ${max} paket per ${period} untuk pilihan ini.`);
                return;
            }
        });
        updateLimits();
    }

    // Modal behavior for click outside
    const modals = ['modal-farmasi', 'modal-appointment', 'modal-ems', 'modal-feedback'];
    modals.forEach(id => {
        const modal = document.getElementById(id);
        if(modal) {
            modal.addEventListener('click', (event) => {
                if (event.target === modal) {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                }
            });
        }
    });

    // Check if there are errors, open respective modal
    @if($errors->has('ic_name') || $errors->has('quantity') || $errors->has('order_type') || $errors->has('ktp_photo'))
        document.getElementById('modal-farmasi').classList.remove('hidden');
        document.getElementById('modal-farmasi').classList.add('flex');
    @endif

    @if($errors->has('patient_name') || $errors->has('phone_number') || $errors->has('appointment_date') || $errors->has('discord_username') || $errors->has('complaint') || $errors->has('specialization') || $errors->has('doctor_type'))
        document.getElementById('modal-appointment').classList.remove('hidden');
        document.getElementById('modal-appointment').classList.add('flex');
    @endif

    @if($errors->has('full_name') || $errors->has('discord') || $errors->has('vision_mission') || $errors->has('age') || $errors->has('roblox_username') || $errors->has('ktp_image') || $errors->has('roleplay_experience') || $errors->has('join_reason'))
        document.getElementById('modal-ems').classList.remove('hidden');
        document.getElementById('modal-ems').classList.add('flex');
    @endif

    @if($errors->has('name') || $errors->has('category') || $errors->has('message'))
        document.getElementById('modal-feedback').classList.remove('hidden');
        document.getElementById('modal-feedback').classList.add('flex');
    @endif
</script>