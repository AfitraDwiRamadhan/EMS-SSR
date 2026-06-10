@extends('layouts.management')

@section('title', 'EMS Registrations Batches')
@section('subtitle', 'Pilih atau buat batch pendaftaran')

@section('content')

<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h2 class="text-xl font-bold text-white">Batch Pendaftaran</h2>
    </div>
    
    <div class="flex items-center gap-4">
        <form action="{{ route('management.ems-registrations.batches.store') }}" method="POST" class="flex items-center gap-2">
            @csrf
            <input type="text" name="name" placeholder="Nama Batch Baru..." class="rounded-xl border border-white/10 bg-white/5 px-4 py-2 text-sm text-white focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary" required>
            <button type="submit" class="rounded-xl bg-primary px-4 py-2 text-sm font-semibold text-white hover:bg-primary/90 transition">
                Buat Batch
            </button>
        </form>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
    @forelse($batches as $batch)
        <div class="relative group flex flex-col rounded-3xl border {{ $batch->is_active ? 'border-primary' : 'border-white/10' }} bg-card p-6 shadow-sm transition hover:shadow-md">
            
            <div class="flex items-start justify-between mb-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-primary/10 text-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                    </svg>
                </div>

                <!-- Toggle Switch -->
                <form action="{{ route('management.ems-registrations.batches.toggle', $batch) }}" method="POST">
                    @csrf
                    <button type="submit" class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors {{ $batch->is_active ? 'bg-primary' : 'bg-gray-600' }}">
                        <span class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform {{ $batch->is_active ? 'translate-x-6' : 'translate-x-1' }}"></span>
                    </button>
                </form>
            </div>

            <a href="{{ route('management.ems-registrations.batch.show', $batch) }}" class="flex-1 block">
                <h3 class="text-lg font-bold text-white mb-1">{{ $batch->name }}</h3>
                <p class="text-sm text-gray-400 mb-4">{{ $batch->registrations_count }} Pendaftar</p>
            </a>

            <div class="mt-auto flex items-center justify-between border-t border-white/5 pt-4">
                <span class="text-xs {{ $batch->is_active ? 'text-primary font-medium' : 'text-gray-500' }}">
                    {{ $batch->is_active ? 'Buka (Aktif)' : 'Tutup' }}
                </span>

                <form action="{{ route('management.ems-registrations.batches.destroy', $batch) }}" method="POST" onsubmit="return confirm('Hapus batch ini beserta semua pendaftar di dalamnya?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-500 hover:text-red-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </button>
                </form>
            </div>

        </div>
    @empty
        <div class="col-span-full rounded-3xl border border-white/10 bg-white/5 p-12 text-center">
            <p class="text-gray-400 mb-4">Belum ada batch pendaftaran yang dibuat.</p>
        </div>
    @endforelse
</div>

@endsection