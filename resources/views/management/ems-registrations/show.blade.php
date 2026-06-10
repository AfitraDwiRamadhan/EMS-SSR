@extends('layouts.management')

@section('title', 'EMS Registrations')
@section('subtitle', 'Daftar pendaftar EMS SUNSHYNE - ' . $batch->name)

@section('content')

<!-- Header Actions -->
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div class="flex items-center gap-4">
        <a href="{{ route('management.ems-registrations.index') }}" class="inline-flex items-center justify-center rounded-xl bg-white/5 p-2 text-white hover:bg-white/10 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
        </a>
        <h2 class="text-xl font-bold text-white">{{ $batch->name }}</h2>
    </div>

    <!-- Date Filter -->
    <form method="GET" action="{{ route('management.ems-registrations.batch.show', $batch) }}" class="flex items-center gap-2">
        <input type="date" name="start_date" value="{{ request('start_date') }}" class="rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-sm text-white focus:border-primary focus:outline-none" placeholder="Mulai Tanggal">
        <span class="text-white">-</span>
        <input type="date" name="end_date" value="{{ request('end_date') }}" class="rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-sm text-white focus:border-primary focus:outline-none" placeholder="Sampai Tanggal">
        <button type="submit" class="rounded-xl bg-white/10 px-4 py-2 text-sm font-semibold text-white hover:bg-white/20 transition">Filter</button>
        @if(request('start_date') || request('end_date'))
            <a href="{{ route('management.ems-registrations.batch.show', $batch) }}" class="rounded-xl bg-red-600/10 px-4 py-2 text-sm font-semibold text-red-500 hover:bg-red-600 hover:text-white transition">Reset</a>
        @endif
    </form>

    <div class="flex flex-wrap items-center justify-end gap-3">
        <a href="{{ route('management.ems-registrations.export.pdf', $batch) }}" class="inline-flex items-center gap-2 rounded-xl bg-red-600/10 px-4 py-2 text-sm font-semibold text-red-500 hover:bg-red-600 hover:text-white transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            Export PDF
        </a>
        <a href="{{ route('management.ems-registrations.export.word', $batch) }}" class="inline-flex items-center gap-2 rounded-xl bg-blue-600/10 px-4 py-2 text-sm font-semibold text-blue-500 hover:bg-blue-600 hover:text-white transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            Export Word
        </a>
        <a href="{{ route('management.ems-registrations.export.excel', $batch) }}" class="inline-flex items-center gap-2 rounded-xl bg-green-600/10 px-4 py-2 text-sm font-semibold text-green-500 hover:bg-green-600 hover:text-white transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            Export CSV
        </a>
        <a href="{{ route('management.ems-registrations.export.xlsx', $batch) }}" class="inline-flex items-center gap-2 rounded-xl bg-green-600/10 px-4 py-2 text-sm font-semibold text-emerald-500 hover:bg-green-600 hover:text-white transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            Export XLSX
        </a>
    </div>
</div>

<!-- Table -->
<div class="overflow-x-auto rounded-3xl border border-white/10 bg-card">

    <table class="w-full">

        <thead class="border-b border-white/10 bg-white/5">

            <tr>

                <th class="px-6 py-5 text-left text-sm font-semibold text-gray-300">
                    Nama
                </th>

                <th class="px-6 py-5 text-left text-sm font-semibold text-gray-300">
                    Umur
                </th>

                <th class="px-6 py-5 text-left text-sm font-semibold text-gray-300">
                    Discord
                </th>

                <th class="px-6 py-5 text-left text-sm font-semibold text-gray-300">
                    Username Roblox
                </th>

                <th class="px-6 py-5 text-left text-sm font-semibold text-gray-300">
                    Visi Misi
                </th>

                <th class="px-6 py-5 text-left text-sm font-semibold text-gray-300">
                    Pengalaman Roleplay
                </th>

                <th class="px-6 py-5 text-left text-sm font-semibold text-gray-300">
                    Alasan Bergabung
                </th>

                <th class="px-6 py-5 text-left text-sm font-semibold text-gray-300">
                    Status
                </th>

                <th class="px-6 py-5 text-left text-sm font-semibold text-gray-300">
                    KTP
                </th>

                <th class="px-6 py-5 text-left text-sm font-semibold text-gray-300">
                    Aksi
                </th>

            </tr>

        </thead>

        <tbody>

            @forelse($registrations as $registration)

            @php
                $statusStyles = [
                    'Pending' => 'bg-yellow-600 text-white',
                    'Accepted' => 'bg-green-600 text-white',
                    'Rejected' => 'bg-red-600 text-white',
                ];
                $statusLabels = [
                    'Pending' => 'Belum Selesai',
                    'Accepted' => 'Accept',
                    'Rejected' => 'Reject',
                ];
            @endphp

            <tr class="border-b border-white/5">

                <td class="px-6 py-5 text-white">
                    <button type="button" class="text-primary hover:underline font-semibold text-left show-detail-btn"
                        data-detail="{{ base64_encode(json_encode([
                            'full_name' => $registration->full_name,
                            'age' => $registration->age,
                            'discord' => $registration->discord,
                            'roblox_username' => $registration->roblox_username ?? '-',
                            'vision_mission' => $registration->vision_mission ?? '-',
                            'roleplay_experience' => $registration->roleplay_experience ?? '-',
                            'join_reason' => $registration->join_reason ?? '-',
                            'status' => $registration->status,
                            'ktp_image' => asset('storage/' . $registration->ktp_image),
                            'accept_url' => route('management.ems-registrations.status', $registration),
                            'reject_url' => route('management.ems-registrations.status', $registration),
                            'delete_url' => route('management.ems-registrations.destroy', $registration),
                        ])) }}">
                        {{ $registration->full_name }}
                    </button>
                </td>

                <td class="px-6 py-5 text-gray-300">
                    {{ $registration->age }}
                </td>

                <td class="px-6 py-5 text-gray-300">
                    {{ $registration->discord }}
                </td>

                <td class="px-6 py-5 text-gray-300">
                    {{ $registration->roblox_username ?? '-' }}
                </td>

                <td class="px-6 py-5 text-gray-300">
                    {{ Str::limit($registration->vision_mission ?? '-', 30) }}
                </td>

                <td class="px-6 py-5 text-gray-300">
                    {{ Str::limit($registration->roleplay_experience ?? '-', 30) }}
                </td>

                <td class="px-6 py-5 text-gray-300">
                    {{ Str::limit($registration->join_reason ?? '-', 30) }}
                </td>

                <td class="px-6 py-5">

                    <span class="rounded-xl px-4 py-2 text-sm {{ $statusStyles[$registration->status] ?? 'bg-gray-500/10 text-gray-300' }}">

                        {{ $statusLabels[$registration->status] ?? $registration->status }}

                    </span>

                </td>

                <td class="px-6 py-5">

                    <button
                        type="button"
                        data-ktp-image="{{ asset('storage/' . $registration->ktp_image) }}"
                        class="text-primary hover:text-secondary cursor-pointer bg-primary/10 px-3 py-2 rounded-lg font-semibold text-sm transition hover:bg-primary/20">

                        Lihat KTP

                    </button>

                </td>

                <td class="px-6 py-5">

                    <div class="flex flex-wrap items-center gap-2">

                        @if($registration->status !== 'Accepted')

                            <form action="{{ route('management.ems-registrations.status', $registration) }}" method="POST" class="inline-flex">
                                @csrf
                                <input type="hidden" name="status" value="Accepted">
                                <button type="submit" class="rounded-xl bg-green-600 px-3 py-2 text-xs font-semibold text-white hover:bg-green-700 transition">
                                    Accept
                                </button>
                            </form>

                        @endif

                        @if($registration->status !== 'Rejected')

                            <form action="{{ route('management.ems-registrations.status', $registration) }}" method="POST" class="inline-flex">
                                @csrf
                                <input type="hidden" name="status" value="Rejected">
                                <button type="submit" class="rounded-xl bg-red-600 px-3 py-2 text-xs font-semibold text-white hover:bg-red-700 transition">
                                    Reject
                                </button>
                            </form>

                        @endif

                        @if($registration->status === 'Accepted' || $registration->status === 'Rejected')

                            <span class="rounded-xl bg-blue-600 px-3 py-2 text-xs font-semibold text-white">
                                Selesai
                            </span>

                        @else

                            <span class="rounded-xl bg-yellow-600 px-3 py-2 text-xs font-semibold text-white">
                                Belum Selesai
                            </span>

                        @endif

                        <form action="{{ route('management.ems-registrations.destroy', $registration) }}" method="POST" class="inline-flex" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pendaftaran ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-xl bg-red-600 px-3 py-2 text-xs font-semibold text-white hover:bg-red-700 transition">
                                Delete
                            </button>
                        </form>

                    </div>

                </td>

            </tr>
            @empty
            <tr>
                <td colspan="10" class="px-6 py-8 text-center text-gray-400">
                    Belum ada data pendaftaran EMS.
                </td>
            </tr>
            @endforelse

        </tbody>

    </table>

</div>

<!-- Detail Modal -->
<div id="detailModal" class="fixed inset-0 z-[998] hidden items-center justify-center bg-black/80 px-4 py-6 sm:p-6" aria-hidden="true">
    <div class="relative flex w-full max-w-5xl flex-col rounded-3xl bg-[#0f172a] border border-white/10 shadow-2xl max-h-[90vh]">
        <!-- Header -->
        <div class="flex-none flex items-center justify-between border-b border-white/10 p-6">
            <h2 class="text-xl font-bold text-white">Detail Pendaftaran EMS</h2>
            <button type="button" id="closeDetailModal" class="rounded-full bg-white/5 p-2 text-gray-400 hover:bg-white/10 hover:text-white transition">
                ✕
            </button>
        </div>

        <!-- Body (Scrollable) -->
        <div class="flex-1 overflow-y-auto p-6">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                <!-- Left Column: Info & KTP -->
                <div class="space-y-6 lg:col-span-1">
                    <div class="rounded-2xl bg-white/5 p-5 border border-white/10 space-y-4">
                        <div>
                            <p class="text-xs font-medium text-gray-400 uppercase tracking-wider">Nama Lengkap</p>
                            <p id="detailName" class="mt-1 text-base font-semibold text-white"></p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-gray-400 uppercase tracking-wider">Umur</p>
                            <p id="detailAge" class="mt-1 text-sm text-gray-300"></p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-gray-400 uppercase tracking-wider">Discord</p>
                            <p id="detailDiscord" class="mt-1 text-sm text-gray-300"></p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-gray-400 uppercase tracking-wider">Username Roblox</p>
                            <p id="detailRoblox" class="mt-1 text-sm text-gray-300"></p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-gray-400 uppercase tracking-wider">Status</p>
                            <div id="detailStatus" class="mt-2 inline-flex"></div>
                        </div>
                    </div>

                    <div class="rounded-2xl bg-white/5 p-5 border border-white/10">
                        <p class="text-xs font-medium text-gray-400 uppercase tracking-wider mb-3">Foto KTP</p>
                        <img id="detailKtpImage" src="" alt="KTP" class="w-full rounded-xl object-cover cursor-pointer hover:opacity-80 transition border border-white/10 shadow-sm" style="max-height: 200px;">
                        <p class="text-[11px] text-gray-500 mt-2 text-center">Klik gambar untuk memperbesar</p>
                    </div>
                </div>

                <!-- Right Column: Text Answers -->
                <div class="space-y-6 lg:col-span-2">
                    <div class="rounded-2xl bg-white/5 p-5 border border-white/10">
                        <h3 class="text-sm font-semibold text-white mb-3 flex items-center gap-2">
                            Visi & Misi
                        </h3>
                        <div id="detailVisi" class="text-sm text-gray-300 leading-relaxed whitespace-pre-wrap"></div>
                    </div>

                    <div class="rounded-2xl bg-white/5 p-5 border border-white/10">
                        <h3 class="text-sm font-semibold text-white mb-3 flex items-center gap-2">
                            Pengalaman Roleplay
                        </h3>
                        <div id="detailPengalaman" class="text-sm text-gray-300 leading-relaxed whitespace-pre-wrap"></div>
                    </div>

                    <div class="rounded-2xl bg-white/5 p-5 border border-white/10">
                        <h3 class="text-sm font-semibold text-white mb-3 flex items-center gap-2">
                            Alasan Bergabung
                        </h3>
                        <div id="detailAlasan" class="text-sm text-gray-300 leading-relaxed whitespace-pre-wrap"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer (Actions) -->
        <div class="flex-none border-t border-white/10 p-6 bg-white/[0.02] rounded-b-3xl">
            <div class="flex flex-wrap items-center justify-end gap-3" id="detailActions">
                <!-- Action buttons injected via JS -->
            </div>
        </div>
    </div>
</div>

<!-- KTP Modal -->
<div id="ktpModal" class="fixed inset-0 z-[999] hidden items-center justify-center bg-black/80 px-4 sm:px-8 py-8" aria-hidden="true">

    <div class="relative w-auto max-w-2xl rounded-3xl bg-[#0f172a] p-4 shadow-2xl border border-white/10 mx-auto">

        <div class="mb-3 flex items-center justify-between">

            <h2 class="text-lg font-semibold text-white">
                Preview KTP
            </h2>

            <button
                type="button"
                id="closeKtpModal"
                class="rounded-full border border-white/10 px-3 py-1 text-white hover:bg-white/10 bg-white/5 transition">
                ✕
            </button>

        </div>

        <img
            id="ktpPreview"
            src=""
            alt="Preview KTP"
            class="max-h-[60vh] max-w-full rounded-2xl bg-[#0B1120] border border-white/5 object-contain">

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // KTP Modal Logic
        const ktpModal = document.getElementById('ktpModal');
        const ktpPreview = document.getElementById('ktpPreview');
        const closeKtpModalBtn = document.getElementById('closeKtpModal');
        const detailModal = document.getElementById('detailModal');

        const openKtp = function(src) {
            ktpPreview.src = src;
            ktpModal.classList.remove('hidden');
            ktpModal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        };

        const closeKtpModal = function () {
            ktpModal.classList.add('hidden');
            ktpModal.classList.remove('flex');
            ktpPreview.removeAttribute('src');
            if(detailModal.classList.contains('hidden')) {
                document.body.classList.remove('overflow-hidden');
            }
        };

        document.querySelectorAll('[data-ktp-image]').forEach(function (button) {
            button.addEventListener('click', function () {
                openKtp(this.dataset.ktpImage);
            });
        });

        document.getElementById('detailKtpImage').addEventListener('click', function() {
             openKtp(this.src);
        });

        closeKtpModalBtn.addEventListener('click', closeKtpModal);

        ktpModal.addEventListener('click', function (event) {
            if (event.target === ktpModal) {
                closeKtpModal();
            }
        });

        // Detail Modal Logic
        const closeDetailBtn = document.getElementById('closeDetailModal');

        const closeDetail = function () {
            detailModal.classList.add('hidden');
            detailModal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        };

        document.querySelectorAll('.show-detail-btn').forEach(function (button) {
            button.addEventListener('click', function () {
                const data = JSON.parse(atob(this.dataset.detail));
                
                document.getElementById('detailName').textContent = data.full_name;
                document.getElementById('detailAge').textContent = data.age;
                document.getElementById('detailDiscord').textContent = data.discord;
                document.getElementById('detailRoblox').textContent = data.roblox_username;
                document.getElementById('detailVisi').textContent = data.vision_mission;
                document.getElementById('detailPengalaman').textContent = data.roleplay_experience;
                document.getElementById('detailAlasan').textContent = data.join_reason;
                
                const statusContainer = document.getElementById('detailStatus');
                let statusClasses = 'bg-yellow-600 text-white';
                let statusLabel = 'Belum Selesai';
                if(data.status === 'Accepted') {
                    statusClasses = 'bg-green-600 text-white';
                    statusLabel = 'Accept';
                }
                else if(data.status === 'Rejected') {
                    statusClasses = 'bg-red-600 text-white';
                    statusLabel = 'Reject';
                }
                
                statusContainer.innerHTML = `<span class="rounded-xl px-3 py-1.5 text-xs font-semibold ${statusClasses}">${statusLabel}</span>`;

                const ktpImage = document.getElementById('detailKtpImage');
                ktpImage.src = data.ktp_image;

                // Build actions
                let actionsHtml = '';
                const csrfToken = '{{ csrf_token() }}';

                if(data.status !== 'Accepted') {
                    actionsHtml += `
                        <form action="${data.accept_url}" method="POST" class="inline-flex">
                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="status" value="Accepted">
                            <button type="submit" class="rounded-xl bg-green-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-green-700 transition-all">
                                Terima Pendaftar
                            </button>
                        </form>
                    `;
                }

                if(data.status !== 'Rejected') {
                    actionsHtml += `
                        <form action="${data.reject_url}" method="POST" class="inline-flex">
                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="status" value="Rejected">
                            <button type="submit" class="rounded-xl bg-red-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-red-700 transition-all">
                                Tolak
                            </button>
                        </form>
                    `;
                }

                if(data.status === 'Accepted' || data.status === 'Rejected') {
                    actionsHtml += `
                        <span class="rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white">
                            Selesai diproses
                        </span>
                    `;
                }

                actionsHtml += `
                    <form action="${data.delete_url}" method="POST" class="inline-flex ml-auto" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pendaftaran ini?');">
                        <input type="hidden" name="_token" value="${csrfToken}">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="rounded-xl bg-red-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-red-700 transition-all">
                            Hapus Data
                        </button>
                    </form>
                `;

                document.getElementById('detailActions').innerHTML = actionsHtml;

                detailModal.classList.remove('hidden');
                detailModal.classList.add('flex');
                document.body.classList.add('overflow-hidden');
            });
        });

        closeDetailBtn.addEventListener('click', closeDetail);

        detailModal.addEventListener('click', function (event) {
            if (event.target === detailModal) {
                closeDetail();
            }
        });

        // Global keydown for Modals
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                if (!ktpModal.classList.contains('hidden')) {
                    closeKtpModal();
                } else if (!detailModal.classList.contains('hidden')) {
                    closeDetail();
                }
            }
        });
    });
</script>

@endsection