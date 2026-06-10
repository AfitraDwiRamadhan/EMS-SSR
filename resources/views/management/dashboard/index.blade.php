@extends('layouts.management')

@section('title', 'Overview')
@section('subtitle', 'Statistik dan ringkasan aktivitas EMS')

@section('content')

<div class="space-y-8">

    <!-- Statistik -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

        <!-- Stat Card 1 -->
        <div class="bg-white border border-gray-100 rounded-3xl p-6 relative overflow-hidden group hover:shadow-xl hover:-translate-y-1 transition-all duration-300 min-h-[160px] flex flex-col justify-between shadow-sm">
            
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-primary/10 rounded-full blur-2xl group-hover:bg-primary/20 transition duration-300"></div>

            <div class="relative z-10">

                <h3 class="text-slate-500 font-bold text-sm tracking-wide uppercase mb-3">
                    Total Jam Duty
                </h3>

                <div class="flex items-end gap-3">

                    <p class="text-4xl font-extrabold text-navy leading-none">
                        0
                        <span class="text-lg text-slate-400 font-medium ml-1">
                            h
                        </span>
                    </p>

                    <span class="text-green-600 text-xs font-bold bg-green-100 px-2.5 py-1 rounded-lg">
                        +0%
                    </span>

                </div>

            </div>

        </div>

        <!-- Stat Card 2 -->
        <div class="bg-white border border-gray-100 rounded-3xl p-6 relative overflow-hidden group hover:shadow-xl hover:-translate-y-1 transition-all duration-300 min-h-[160px] flex flex-col justify-between shadow-sm">

            <div class="absolute -right-6 -top-6 w-24 h-24 bg-blue-500/10 rounded-full blur-2xl group-hover:bg-blue-500/20 transition duration-300"></div>

            <div class="relative z-10">

                <h3 class="text-slate-500 font-bold text-sm tracking-wide uppercase mb-3">
                    Anggota Aktif
                </h3>

                <div class="flex items-end gap-3">

                    <p class="text-4xl font-extrabold text-navy leading-none">
                        0
                    </p>

                </div>

            </div>

        </div>

        <!-- Stat Card 3 -->
        <div class="bg-white border border-gray-100 rounded-3xl p-6 relative overflow-hidden group hover:shadow-xl hover:-translate-y-1 transition-all duration-300 min-h-[160px] flex flex-col justify-between shadow-sm">

            <div class="absolute -right-6 -top-6 w-24 h-24 bg-purple-500/10 rounded-full blur-2xl group-hover:bg-purple-500/20 transition duration-300"></div>

            <div class="relative z-10">

                <h3 class="text-slate-500 font-bold text-sm tracking-wide uppercase mb-3">
                    Janji Temu Dokter
                </h3>

                <div class="flex items-end gap-3">

                    <p class="text-4xl font-extrabold text-navy leading-none">
                        0
                    </p>

                    <span class="text-primary text-xs font-bold bg-yellow-100 px-2.5 py-1 rounded-lg">
                        Pending
                    </span>

                </div>

            </div>

        </div>

        <!-- Stat Card 4 -->
        <div class="bg-white border border-gray-100 rounded-3xl p-6 relative overflow-hidden group hover:shadow-xl hover:-translate-y-1 transition-all duration-300 min-h-[160px] flex flex-col justify-between shadow-sm">

            <div class="absolute -right-6 -top-6 w-24 h-24 bg-green-500/10 rounded-full blur-2xl group-hover:bg-green-500/20 transition duration-300"></div>

            <div class="relative z-10">

                <h3 class="text-slate-500 font-bold text-sm tracking-wide uppercase mb-3">
                    Penjualan Obat
                </h3>

                <div class="flex items-end gap-3">

                    <p class="text-4xl font-extrabold text-navy leading-none">
                        $0
                    </p>

                </div>

            </div>

        </div>

    </div>

    <!-- Grafik Statistik -->
    <div class="bg-white border border-gray-100 rounded-3xl p-8 shadow-sm">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-xl font-bold text-navy">Statistik Aktivitas EMS</h3>
                <p class="text-slate-500 text-sm mt-1">Pantauan total jam duty, anggota aktif, dan penjualan obat bulan ini.</p>
            </div>
            <select class="bg-slate-50 border border-gray-200 text-navy text-sm rounded-xl px-4 py-2 font-medium focus:outline-none focus:ring-2 focus:ring-primary/20">
                <option>Bulan Ini</option>
                <option>Bulan Lalu</option>
                <option>Tahun Ini</option>
            </select>
        </div>
        <div class="relative h-[300px] w-full">
            <canvas id="emsStatsChart"></canvas>
        </div>
    </div>

    <!-- Konten Tambahan -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

        <!-- Pengaturan -->
        <div class="bg-white border border-gray-100 rounded-3xl p-8 h-full shadow-sm">

            <h3 class="text-xl font-bold text-navy mb-2">
                Pengaturan Beranda
            </h3>

            <p class="text-slate-500 text-sm mb-6 leading-relaxed">
                Kelola konten yang ditampilkan di halaman publik website.
            </p>

            <div class="space-y-3">

                <a href="#"
                   class="block w-full flex items-center justify-between p-4 rounded-2xl bg-slate-50 hover:bg-white hover:shadow-md border border-transparent hover:border-gray-100 transition-all duration-300 group">

                    <div class="flex items-center gap-4">

                        <div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center text-xl shadow-sm">
                            📸
                        </div>

                        <div class="text-left">

                            <p class="text-navy font-bold text-base">
                                Dokumentasi
                            </p>

                            <p class="text-xs text-slate-500 font-medium">
                                Kelola foto kegiatan EMS
                            </p>

                        </div>

                    </div>

                    <span class="text-primary font-bold text-xl transform group-hover:translate-x-1 transition-transform duration-300">
                        &rarr;
                    </span>

                </a>

                <a href="#"
                   class="block w-full flex items-center justify-between p-4 rounded-2xl bg-slate-50 hover:bg-white hover:shadow-md border border-transparent hover:border-gray-100 transition-all duration-300 group">

                    <div class="flex items-center gap-4">

                        <div class="w-12 h-12 rounded-xl bg-blue-500/10 flex items-center justify-center text-xl shadow-sm">
                            🏢
                        </div>

                        <div class="text-left">

                            <p class="text-navy font-bold text-base">
                                Struktur Organisasi
                            </p>

                            <p class="text-xs text-slate-500 font-medium">
                                Update tenaga medis &amp; jabatan
                            </p>

                        </div>

                    </div>

                    <span class="text-primary font-bold text-xl transform group-hover:translate-x-1 transition-transform duration-300">
                        &rarr;
                    </span>

                </a>

            </div>

        </div>

        <!-- Aktivitas -->
        <div class="bg-white border border-gray-100 rounded-3xl p-8 h-full shadow-sm">

            <h3 class="text-xl font-bold text-navy mb-6">
                Aktivitas Terbaru
            </h3>

            <div class="space-y-6">

                <!-- Timeline Item -->
                <div class="flex gap-4 items-start relative">
                    <div class="absolute top-12 bottom-[-24px] left-6 w-px bg-gray-100"></div>
                    <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center flex-shrink-0 text-blue-500 shadow-sm border border-blue-100 z-10">
                        📝
                    </div>

                    <div class="pt-1">

                        <p class="text-navy font-bold text-sm">
                            Sistem Dashboard disiapkan.
                        </p>

                        <p class="text-xs text-slate-500 font-medium mt-1">
                            Hari ini
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- Script Chart.js -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('emsStatsChart').getContext('2d');
        
        // Data Mockup (Bisa dihubungkan dengan data backend nanti)
        const labels = ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4'];
        const dutyHoursData = [120, 150, 180, 130];
        const activeMembersData = [20, 22, 25, 24];
        const medicineSalesData = [300, 450, 400, 550]; // dalam satuan dolar/qty

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Total Jam Duty',
                        data: dutyHoursData,
                        backgroundColor: 'rgba(59, 130, 246, 0.8)', // Blue
                        borderRadius: 6,
                        barPercentage: 0.5,
                        categoryPercentage: 0.8
                    },
                    {
                        label: 'Anggota Aktif',
                        data: activeMembersData,
                        backgroundColor: 'rgba(234, 179, 8, 0.8)', // Primary/Yellow
                        borderRadius: 6,
                        barPercentage: 0.5,
                        categoryPercentage: 0.8
                    },
                    {
                        label: 'Penjualan Obat ($)',
                        type: 'line',
                        data: medicineSalesData,
                        borderColor: 'rgba(34, 197, 94, 1)', // Green
                        backgroundColor: 'rgba(34, 197, 94, 0.1)',
                        borderWidth: 3,
                        tension: 0.4,
                        fill: true,
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            font: {
                                family: "'Plus Jakarta Sans', sans-serif",
                                weight: '600'
                            },
                            color: '#64748B' // slate-500
                        }
                    },
                    tooltip: {
                        backgroundColor: '#1E293B',
                        titleFont: { family: "'Plus Jakarta Sans', sans-serif" },
                        bodyFont: { family: "'Plus Jakarta Sans', sans-serif" },
                        padding: 12,
                        cornerRadius: 8
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false,
                            drawBorder: false
                        },
                        ticks: {
                            font: { family: "'Plus Jakarta Sans', sans-serif" },
                            color: '#94A3B8' // slate-400
                        }
                    },
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        grid: {
                            color: '#F1F5F9', // slate-100
                            drawBorder: false
                        },
                        ticks: {
                            font: { family: "'Plus Jakarta Sans', sans-serif" },
                            color: '#94A3B8'
                        }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        grid: {
                            drawOnChartArea: false, // only want the grid lines for one axis to show up
                        },
                        ticks: {
                            font: { family: "'Plus Jakarta Sans', sans-serif" },
                            color: '#94A3B8'
                        }
                    }
                }
            }
        });
    });
</script>

@endsection