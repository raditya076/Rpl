@extends('layouts.app')

@section('title', 'Cari Pekerjaan')

@section('content')
<!-- Hero / Header Section -->
<div class="glass-panel p-8 rounded-3xl mb-8 relative overflow-hidden bg-gradient-to-r from-slate-900/80 via-slate-900/40 to-indigo-950/20">
    <div class="absolute top-0 right-0 w-96 h-96 bg-indigo-500/10 rounded-full blur-3xl -z-10"></div>
    <div class="max-w-2xl">
        <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight text-white mb-4">
            Temukan Karir <span class="bg-clip-text text-transparent bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400">Terbaik Anda</span>
        </h1>
        <p class="text-slate-400 text-base md:text-lg mb-6">
            Jelajahi berbagai kesempatan karir terbaik dari perusahaan-perusahaan terkemuka. Lamar dengan mudah menggunakan satu unggahan CV.
        </p>
    </div>
</div>

<!-- Search & Filter Bar -->
<div class="glass-panel p-5 rounded-2xl mb-8">
    <form action="{{ route('jobs.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <!-- Search Input -->
        <div class="md:col-span-2 relative">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-500 pointer-events-none">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </span>
            <input type="text" name="search" value="{{ request('search') }}"
                class="block w-full pl-10 pr-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-sm text-slate-200 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 transition-all"
                placeholder="Cari posisi pekerjaan atau deskripsi...">
        </div>

        <!-- Job Type Filter -->
        <div class="relative">
            <select name="type" 
                class="block w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-sm text-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 transition-all">
                <option value="">Semua Tipe Kerja</option>
                <option value="full_time" {{ request('type') == 'full_time' ? 'selected' : '' }}>Full Time</option>
                <option value="part_time" {{ request('type') == 'part_time' ? 'selected' : '' }}>Part Time</option>
                <option value="contract" {{ request('type') == 'contract' ? 'selected' : '' }}>Contract</option>
                <option value="internship" {{ request('type') == 'internship' ? 'selected' : '' }}>Internship</option>
            </select>
        </div>

        <!-- Actions -->
        <div class="flex space-x-2">
            <button type="submit" class="glow-button flex-1 py-2.5 px-4 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-sm font-semibold shadow-md transition-all">
                Cari
            </button>
            @if(request()->filled('search') || request()->filled('type'))
                <a href="{{ route('jobs.index') }}" class="py-2.5 px-4 bg-slate-800 hover:bg-slate-700 text-slate-300 rounded-xl text-sm font-medium transition-all">
                    Reset
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Jobs Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($jobs as $job)
        <div class="glass-panel p-6 rounded-2xl shadow-lg flex flex-col justify-between hover:border-slate-700/80 transition-all group">
            <div>
                <!-- Top Section -->
                <div class="flex justify-between items-start mb-4">
                    <span class="text-xs px-2.5 py-1 rounded-md font-bold uppercase tracking-wider bg-indigo-500/10 text-indigo-400 border border-indigo-500/20">
                        {{ $job->type_label }}
                    </span>
                    <span class="text-xs text-slate-500 font-medium">
                        {{ $job->created_at->diffForHumans() }}
                    </span>
                </div>

                <!-- Title & Salary -->
                <a href="{{ route('jobs.show', $job->id) }}" class="block mb-2">
                    <h3 class="text-lg font-bold text-white group-hover:text-indigo-400 transition-colors leading-tight">
                        {{ $job->title }}
                    </h3>
                </a>

                <div class="flex items-center text-emerald-400 text-sm font-semibold mb-4">
                    <svg class="h-4 w-4 mr-1.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ $job->salary_range }}</span>
                </div>

                <!-- Description Snippet -->
                <p class="text-slate-400 text-xs line-clamp-3 mb-6 leading-relaxed">
                    {{ Str::limit(strip_tags($job->description), 140) }}
                </p>
            </div>

            <!-- Card Footer -->
            <div class="border-t border-slate-900/60 pt-4 flex items-center justify-between mt-auto">
                <span class="text-[11px] font-semibold text-slate-500 flex items-center">
                    <svg class="h-3.5 w-3.5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    Batas: {{ $job->deadline ? $job->deadline->format('d M Y') : 'Tanpa batas' }}
                </span>
                
                <a href="{{ route('jobs.show', $job->id) }}" class="text-xs font-bold text-indigo-400 hover:text-indigo-300 transition-colors flex items-center group-hover:translate-x-0.5 transform transition-all duration-300">
                    Detail Lowongan
                    <svg class="h-3 w-3 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>
        </div>
    @empty
        <div class="col-span-full text-center py-12 glass-panel rounded-2xl">
            <svg class="mx-auto h-12 w-12 text-slate-600 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <h3 class="text-lg font-bold text-slate-300 mb-1">Lowongan Tidak Ditemukan</h3>
            <p class="text-slate-500 text-sm">Coba ubah kata kunci pencarian Anda atau reset filter.</p>
        </div>
    @endforelse
</div>
@endsection
