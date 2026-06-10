@extends('layouts.app')

@section('content')

<section class="relative min-h-screen flex items-center justify-center pt-24 pb-12 bg-gradient-to-b from-navy via-[#13213A] to-[#101827] overflow-hidden">

    <!-- Glow -->
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[700px] h-[700px] bg-primary/20 blur-3xl rounded-full"></div>

    <div class="relative z-10 w-full max-w-md mx-auto px-6">

        <div class="bg-card border border-white/10 rounded-[40px] p-10 shadow-2xl">

            <div class="text-center mb-10">
                <img src="{{ asset('images/logo.png') }}" class="w-20 h-20 mx-auto mb-6 object-contain">
                
                <h1 class="text-3xl font-heading font-bold text-white">
                    EMS Management
                </h1>
                <p class="text-gray-400 mt-2">Silakan login untuk melanjutkan</p>
            </div>

            <form action="/login" method="POST" class="space-y-6">
                @csrf

                <div>
                    <label class="block text-white font-semibold mb-3">
                        Username
                    </label>
                    <input type="text"
                           name="username"
                           value="{{ old('username') }}"
                           required
                           placeholder="Masukkan username"
                           class="w-full bg-[#0B1120] border {{ $errors->has('username') ? 'border-red-500/80 focus:border-red-500' : 'border-white/10 focus:border-primary' }} rounded-2xl px-6 py-4 text-white focus:outline-none">
                    
                    @error('username')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-white font-semibold mb-3">
                        Password
                    </label>
                    <input type="password"
                           name="password"
                           required
                           placeholder="Masukkan password"
                           class="w-full bg-[#0B1120] border border-white/10 rounded-2xl px-6 py-4 text-white focus:outline-none focus:border-primary">
                </div>

                <div class="pt-4">
                    <button type="submit"
                            class="w-full bg-primary hover:bg-blue-700 transition px-8 py-4 rounded-2xl text-white font-semibold shadow-2xl shadow-blue-500/30">
                        Login
                    </button>
                </div>

            </form>

        </div>

    </div>

</section>

@endsection