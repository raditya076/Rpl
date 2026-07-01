@extends('layouts.app')

@section('title', $job->title)

@section('content')
<!-- Back Link -->
<div class="mb-6">
    <a href="{{ route('jobs.index') }}" class="text-xs font-semibold text-slate-400 hover:text-white transition-colors flex items-center">
        <svg class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Kembali ke Daftar Lowongan
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Left Column: Job Details -->
    <div class="lg:col-span-2 space-y-6">
        <div class="glass-panel p-8 rounded-2xl relative overflow-hidden">
            <!-- Header Info -->
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-900/60 pb-6 mb-6">
                <div>
                    <h1 class="text-3xl font-extrabold text-white mb-2">{{ $job->title }}</h1>
                    <div class="flex items-center text-xs text-slate-400 space-x-4">
                        <span>Diposting {{ $job->created_at->diffForHumans() }}</span>
                        <span>&bull;</span>
                        <span class="font-semibold text-indigo-400 uppercase tracking-wider">{{ $job->type_label }}</span>
                    </div>
                </div>
            </div>

            <!-- Job Description -->
            <div>
                <h3 class="text-lg font-bold text-white mb-4">Deskripsi Pekerjaan</h3>
                <div class="text-slate-300 text-sm leading-relaxed space-y-4 whitespace-pre-line">
                    {{ $job->description }}
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Sidebar (Salary, Deadline & Form) -->
    <div class="space-y-6">
        <!-- Job Quick Info -->
        <div class="glass-panel p-6 rounded-2xl space-y-4">
            <h3 class="text-sm font-bold text-slate-300 uppercase tracking-wider border-b border-slate-950 pb-3 mb-4">Info Ringkas</h3>
            
            <div class="flex items-start space-x-3">
                <div class="p-2 bg-emerald-500/10 rounded-lg text-emerald-400 flex-shrink-0">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <span class="text-xs text-slate-500 block">Kisaran Gaji</span>
                    <span class="text-sm font-bold text-emerald-400">{{ $job->salary_range }}</span>
                </div>
            </div>

            <div class="flex items-start space-x-3">
                <div class="p-2 bg-indigo-500/10 rounded-lg text-indigo-400 flex-shrink-0">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <div>
                    <span class="text-xs text-slate-500 block">Tipe Kontrak</span>
                    <span class="text-sm font-bold text-slate-200">{{ $job->type_label }}</span>
                </div>
            </div>

            <div class="flex items-start space-x-3">
                <div class="p-2 bg-red-500/10 rounded-lg text-red-400 flex-shrink-0">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <span class="text-xs text-slate-500 block">Batas Waktu Lamaran</span>
                    <span class="text-sm font-bold {{ $job->is_expired ? 'text-red-400' : 'text-slate-200' }}">
                        {{ $job->deadline ? $job->deadline->format('d M Y') : 'Tanpa Batas Waktu' }}
                        @if($job->is_expired)
                            <span class="block text-[10px] uppercase font-black text-red-500 mt-0.5">(Kedaluwarsa)</span>
                        @endif
                    </span>
                </div>
            </div>
        </div>

        <!-- Application Form Card -->
        <div class="glass-panel p-6 rounded-2xl">
            <h3 class="text-sm font-bold text-slate-300 uppercase tracking-wider border-b border-slate-950 pb-3 mb-4">Lamar Pekerjaan Ini</h3>

            @if($job->status === 'closed' || $job->is_expired)
                <div class="p-4 bg-red-950/20 border border-red-500/30 rounded-xl text-center">
                    <p class="text-sm text-red-400 font-medium">Maaf, pendaftaran untuk lowongan pekerjaan ini sudah ditutup.</p>
                </div>
            @elseif(!auth()->check())
                <div class="text-center py-4 space-y-4">
                    <p class="text-xs text-slate-400">Anda harus masuk ke akun Pelamar Anda terlebih dahulu untuk mengirimkan lamaran.</p>
                    <a href="{{ route('login') }}" class="glow-button block w-full py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-xs font-semibold transition-all">
                        Masuk Sekarang
                    </a>
                </div>
            @elseif(auth()->user()->isHR())
                <div class="p-4 bg-indigo-950/20 border border-indigo-500/20 rounded-xl text-center text-xs text-indigo-300">
                    Anda login sebagai **HRD**. Silakan login sebagai akun **Pelamar** untuk melamar lowongan ini.
                </div>
            @elseif(auth()->user()->applications()->where('job_listing_id', $job->id)->exists())
                <div class="p-4 bg-emerald-950/20 border border-emerald-500/30 rounded-xl text-center space-y-3">
                    <div class="h-9 w-9 bg-emerald-500/10 border border-emerald-500/20 rounded-full flex items-center justify-center mx-auto text-emerald-400">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <p class="text-xs font-semibold text-emerald-400">Anda telah melamar lowongan ini.</p>
                    <a href="{{ route('applications.index') }}" class="block text-xs font-bold text-slate-300 hover:text-white transition-colors underline">
                        Lihat Status Lamaran Saya
                    </a>
                </div>
            @else
                <form action="{{ route('jobs.apply', $job->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <!-- CV Upload -->
                    <div>
                        <label for="cv" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Unggah CV (PDF, maks 2MB)</label>
                        <input type="file" name="cv" id="cv" required accept=".pdf"
                            class="block w-full text-xs text-slate-400 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-800 file:text-slate-200 hover:file:bg-slate-700 file:cursor-pointer border border-slate-800 bg-slate-950 p-1.5 rounded-xl cursor-pointer focus:outline-none focus:border-indigo-500">
                        @error('cv')
                            <p class="text-red-400 text-[10px] mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Expected Salary -->
                    <div>
                        <label for="expected_salary" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Ekspektasi Gaji Bulanan (Rp)</label>
                        <input type="number" name="expected_salary" id="expected_salary" placeholder="Contoh: 6000000"
                            class="block w-full px-3 py-2 bg-slate-950 border border-slate-800 rounded-xl text-xs text-slate-200 placeholder-slate-600 focus:outline-none focus:border-indigo-500">
                        @error('expected_salary')
                            <p class="text-red-400 text-[10px] mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Cover Letter -->
                    <div>
                        <label for="cover_letter" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Surat Lamaran / Pengantar (Opsional)</label>
                        <textarea name="cover_letter" id="cover_letter" rows="4" placeholder="Tulis pengantar singkat Anda..."
                            class="block w-full px-3 py-2 bg-slate-950 border border-slate-800 rounded-xl text-xs text-slate-200 placeholder-slate-600 focus:outline-none focus:border-indigo-500"></textarea>
                        @error('cover_letter')
                            <p class="text-red-400 text-[10px] mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="glow-button w-full py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white rounded-xl text-xs font-semibold shadow-lg shadow-indigo-600/15 transition-all">
                        Kirim Lamaran Pekerjaan
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
