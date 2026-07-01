@extends('layouts.app')

@section('title', 'Lamaran Saya')

@section('content')
<div class="space-y-6">
    <div class="border-b border-slate-900/60 pb-5">
        <h1 class="text-3xl font-extrabold text-white">Daftar Lamaran Kerja Saya</h1>
        <p class="text-slate-400 text-sm mt-1">Pantau perkembangan status berkas lamaran yang Anda ajukan di sini.</p>
    </div>

    @forelse($applications as $app)
        <div class="glass-panel p-6 rounded-2xl shadow-lg border border-slate-800/80 hover:border-slate-700/80 transition-all flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div class="flex-1 space-y-4">
                <!-- Header -->
                <div class="flex flex-wrap items-center gap-3">
                    <h3 class="text-lg font-bold text-white leading-tight">
                        <a href="{{ route('jobs.show', $app->jobListing->id) }}" class="hover:text-indigo-400 transition-colors">
                            {{ $app->jobListing->title }}
                        </a>
                    </h3>
                    <span>&bull;</span>
                    <span class="text-xs text-slate-500 font-medium">Dikirim {{ $app->created_at->diffForHumans() }}</span>
                </div>

                <!-- App Details -->
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 text-xs">
                    <div>
                        <span class="text-slate-500 block uppercase tracking-wider font-semibold">Tipe Pekerjaan</span>
                        <span class="text-slate-300 font-medium">{{ $app->jobListing->type_label }}</span>
                    </div>
                    <div>
                        <span class="text-slate-500 block uppercase tracking-wider font-semibold">Ekspektasi Gaji</span>
                        <span class="text-slate-300 font-medium">
                            {{ $app->expected_salary ? 'Rp ' . number_format($app->expected_salary, 0, ',', '.') : 'Tidak dicantumkan' }}
                        </span>
                    </div>
                    <div>
                        <span class="text-slate-500 block uppercase tracking-wider font-semibold">Berkas CV</span>
                        <span class="text-slate-300 font-medium flex items-center">
                            <svg class="h-4 w-4 mr-1 text-red-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                            <a href="{{ asset('storage/' . $app->cv_path) }}" target="_blank" class="hover:text-white underline" title="{{ $app->cv_original_name }}">
                                {{ Str::limit($app->cv_original_name, 20) }}
                            </a>
                        </span>
                    </div>
                </div>

                <!-- HR Public Message -->
                @if($app->public_message)
                    <div class="p-3.5 bg-indigo-950/20 border border-indigo-500/20 rounded-xl">
                        <span class="text-[10px] font-black text-indigo-400 uppercase tracking-widest block mb-1">Catatan dari Tim HRD</span>
                        <p class="text-slate-300 text-xs leading-relaxed italic">"{{ $app->public_message }}"</p>
                    </div>
                @endif
            </div>

            <!-- Status Badge -->
            <div class="flex-shrink-0 flex items-center md:justify-end">
                @php
                    $statusColor = match($app->status) {
                        'submitted' => 'bg-slate-500/10 text-slate-400 border border-slate-500/20',
                        'reviewing' => 'bg-yellow-500/10 text-yellow-400 border border-yellow-500/20',
                        'shortlisted' => 'bg-indigo-500/10 text-indigo-400 border border-indigo-500/20',
                        'interview' => 'bg-purple-500/10 text-purple-400 border border-purple-500/20',
                        'offered' => 'bg-pink-500/10 text-pink-400 border border-pink-500/20',
                        'hired' => 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20',
                        'rejected' => 'bg-red-500/10 text-red-400 border border-red-500/20',
                        'withdrawn' => 'bg-slate-700/10 text-slate-500 border border-slate-700/20',
                        default => 'bg-slate-500/10 text-slate-400 border border-slate-500/20',
                    };
                @endphp
                <span class="text-xs px-3.5 py-1.5 rounded-full font-bold uppercase tracking-wider text-center {{ $statusColor }}">
                    {{ $app->status_label }}
                </span>
            </div>
        </div>
    @empty
        <div class="text-center py-16 glass-panel rounded-2xl">
            <svg class="mx-auto h-12 w-12 text-slate-600 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <h3 class="text-lg font-bold text-slate-300 mb-1">Belum Ada Lamaran</h3>
            <p class="text-slate-500 text-sm">Anda belum mengirimkan berkas lamaran ke posisi pekerjaan manapun.</p>
            <div class="mt-4">
                <a href="{{ route('jobs.index') }}" class="glow-button inline-flex py-2.5 px-6 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-xs font-semibold shadow-md transition-all">
                    Jelajahi Lowongan Kerja
                </a>
            </div>
        </div>
    @endforelse
</div>
@endsection
