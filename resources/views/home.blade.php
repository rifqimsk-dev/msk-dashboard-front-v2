@extends('layouts.main')

@section('content')
    <section class="relative bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 rounded-2xl text-white overflow-hidden shadow-lg">
        <!-- Background Decoration -->
        <div class="absolute -top-16 -right-16 w-64 h-64 bg-indigo-500/20 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-16 -left-16 w-64 h-64 bg-sky-500/20 rounded-full blur-3xl"></div>

        <div class="relative z-10 p-10 flex flex-col md:flex-row items-center justify-between gap-8">
            <!-- Text -->
            <div>
                <p class="uppercase tracking-widest text-sm text-gray-300">
                    Selamat datang
                </p>
                <h1 class="text-4xl md:text-5xl font-bold mt-2">
                    Hai,
                    <span class="text-indigo-400">Admin</span> 👋
                </h1>
                <p class="mt-4 max-w-xl text-gray-300 leading-relaxed">
                    Selamat datang di <b>Dashboard Panel</b>. Pantau
                    statistik, dan kontrol data dengan mudah dan
                    cepat.
                </p>

                <!-- Actions -->
                <div class="mt-6 flex flex-wrap gap-4">
                    <a href="{{ route('profiling') }}" class="px-6 py-3 bg-indigo-500 hover:bg-indigo-600 rounded-xl font-semibold transition shadow-lg">
                        Profiling Unit Entry
                    </a>
                    <a href="{{ route('trend') }}" class="px-6 py-3 bg-white/10 hover:bg-white/20 rounded-xl font-semibold transition border border-white/20">
                        Daily Unit Entry Trend
                    </a>
                </div>
            </div>

            <!-- Illustration / Icon -->
            <div class="flex-shrink-0">
                <div class="w-40 h-40 bg-white/10 rounded-2xl flex items-center justify-center shadow-inner">
                    <i class="fas fa-chart-line text-6xl text-indigo-400"></i>
                </div>
            </div>
        </div>
    </section>
@endsection