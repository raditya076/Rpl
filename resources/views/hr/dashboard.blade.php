@extends('layouts.app')

@section('title', 'Dashboard HRD')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 border-b border-slate-900/60 pb-5">
        <div>
            <h1 class="text-3xl font-extrabold text-white">Dashboard Recruiter</h1>
            <p class="text-slate-400 text-sm mt-1">Kelola publikasi lowongan pekerjaan dan tinjau lamaran yang masuk.</p>
        </div>
        <div>
            <a href="{{ route('hr.jobs.create') }}" class="glow-button inline-flex items-center py-2.5 px-5 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white rounded-xl text-sm font-semibold shadow-md transition-all">
                <svg class="h-4.5 w-4.5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                Buat Lowongan Baru
            </a>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="glass-panel p-5 rounded-2xl">
            <span class="text-slate-500 text-xs font-bold uppercase tracking-wider block mb-1">Total Lowongan</span>
            <span class="text-3xl font-black text-white">{{ $totalJobs }}</span>
        </div>
        <div class="glass-panel p-5 rounded-2xl">
            <span class="text-slate-500 text-xs font-bold uppercase tracking-wider block mb-1">Lowongan Aktif</span>
            <span class="text-3xl font-black text-indigo-400">{{ $activeJobs }}</span>
        </div>
        <div class="glass-panel p-5 rounded-2xl">
            <span class="text-slate-500 text-xs font-bold uppercase tracking-wider block mb-1">Total Lamaran Masuk</span>
            <span class="text-3xl font-black text-emerald-400">{{ $totalApplications }}</span>
        </div>
        <div class="glass-panel p-5 rounded-2xl">
            <span class="text-slate-500 text-xs font-bold uppercase tracking-wider block mb-1">Lamaran Perlu Direview</span>
            <span class="text-3xl font-black text-yellow-400">{{ $pendingApplications }}</span>
        </div>
    </div>

    <!-- Job Listings Table/Card -->
    <div class="space-y-4">
        <h2 class="text-xl font-bold text-white">Daftar Lowongan Pekerjaan Anda</h2>

        <div class="glass-panel rounded-2xl overflow-hidden border border-slate-800/80">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-900 bg-slate-900/30 text-xs text-slate-400 uppercase font-semibold tracking-wider">
                            <th class="py-4 px-6">Posisi Lowongan</th>
                            <th class="py-4 px-6">Tipe</th>
                            <th class="py-4 px-6">Kisaran Gaji</th>
                            <th class="py-4 px-6">Batas Waktu</th>
                            <th class="py-4 px-6 text-center">Pelamar</th>
                            <th class="py-4 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-900 text-sm">
                        @forelse($jobListings as $job)
                            <tr class="hover:bg-slate-900/10 transition-colors">
                                <td class="py-4 px-6">
                                    <span class="font-bold text-white block">{{ $job->title }}</span>
                                    <span class="text-xs text-slate-500">Dibuat {{ $job->created_at->format('d M Y') }}</span>
                                </td>
                                <td class="py-4 px-6">
                                    <span class="text-xs px-2 py-0.5 rounded font-semibold bg-indigo-500/10 text-indigo-400 border border-indigo-500/20">
                                        {{ $job->type_label }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-slate-300 font-medium">
                                    {{ $job->salary_range }}
                                </td>
                                <td class="py-4 px-6 text-xs font-semibold text-slate-400">
                                    {{ $job->deadline ? $job->deadline->format('d M Y') : 'Tanpa Batas' }}
                                    @if($job->is_expired)
                                        <span class="text-red-500 block text-[9px] uppercase font-black mt-0.5">(Kedaluwarsa)</span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <span class="inline-flex items-center justify-center px-2.5 py-1 text-xs font-bold leading-none {{ $job->applications_count > 0 ? 'bg-indigo-600 text-white' : 'bg-slate-800 text-slate-400' }} rounded-full">
                                        {{ $job->applications_count }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <a href="{{ route('hr.jobs.applications', $job->id) }}" class="inline-flex items-center text-xs font-bold bg-indigo-500/10 hover:bg-indigo-500 text-indigo-400 hover:text-white px-3.5 py-2 rounded-xl border border-indigo-500/20 hover:border-indigo-500 transition-all">
                                        Lihat Lamaran
                                        <svg class="h-3 w-3 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-12 text-slate-500 text-sm">
                                    Anda belum mempublikasikan lowongan pekerjaan apapun.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
