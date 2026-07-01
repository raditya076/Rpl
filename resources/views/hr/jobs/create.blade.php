@extends('layouts.app')

@section('title', 'Buat Lowongan Baru')

@section('content')
<!-- Back Link -->
<div class="mb-6">
    <a href="{{ route('hr.dashboard') }}" class="text-xs font-semibold text-slate-400 hover:text-white transition-colors flex items-center">
        <svg class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Kembali ke Dashboard HRD
    </a>
</div>

<div class="max-w-2xl mx-auto">
    <div class="glass-panel p-8 rounded-2xl shadow-xl relative overflow-hidden">
        <!-- Glowing gradient accent -->
        <div class="absolute -top-10 -right-10 w-32 h-32 bg-indigo-500/5 rounded-full blur-3xl"></div>

        <div class="border-b border-slate-900 pb-5 mb-6">
            <h2 class="text-2xl font-extrabold text-white">Buat Lowongan Baru</h2>
            <p class="text-slate-400 text-xs mt-1">Lengkapi informasi pekerjaan di bawah ini untuk dipublikasikan.</p>
        </div>

        <form action="{{ route('hr.jobs.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Job Title -->
            <div>
                <label for="title" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Nama Posisi / Pekerjaan</label>
                <input type="text" name="title" id="title" value="{{ old('title') }}" required
                    class="block w-full px-4 py-3 bg-slate-950 border border-slate-800 rounded-xl text-sm text-slate-200 placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 transition-all"
                    placeholder="Contoh: Senior Laravel Developer">
                @error('title')
                    <p class="text-red-400 text-xs mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Job Type -->
            <div>
                <label for="type" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Tipe Pekerjaan</label>
                <select name="type" id="type" required
                    class="block w-full px-4 py-3 bg-slate-950 border border-slate-800 rounded-xl text-sm text-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 transition-all">
                    <option value="full_time" {{ old('type') == 'full_time' ? 'selected' : '' }}>Full Time</option>
                    <option value="part_time" {{ old('type') == 'part_time' ? 'selected' : '' }}>Part Time</option>
                    <option value="contract" {{ old('type') == 'contract' ? 'selected' : '' }}>Contract</option>
                    <option value="internship" {{ old('type') == 'internship' ? 'selected' : '' }}>Internship</option>
                </select>
                @error('type')
                    <p class="text-red-400 text-xs mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Salary Range -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="salary_min" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Gaji Minimal Bulanan (Rp)</label>
                    <input type="number" name="salary_min" id="salary_min" value="{{ old('salary_min') }}" placeholder="Contoh: 5000000"
                        class="block w-full px-4 py-3 bg-slate-950 border border-slate-800 rounded-xl text-sm text-slate-200 placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 transition-all">
                    @error('salary_min')
                        <p class="text-red-400 text-xs mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="salary_max" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Gaji Maksimal Bulanan (Rp)</label>
                    <input type="number" name="salary_max" id="salary_max" value="{{ old('salary_max') }}" placeholder="Contoh: 10000000"
                        class="block w-full px-4 py-3 bg-slate-950 border border-slate-800 rounded-xl text-sm text-slate-200 placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 transition-all">
                    @error('salary_max')
                        <p class="text-red-400 text-xs mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Deadline -->
            <div>
                <label for="deadline" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Batas Akhir Pendaftaran (Deadline)</label>
                <input type="date" name="deadline" id="deadline" value="{{ old('deadline') }}"
                    class="block w-full px-4 py-3 bg-slate-950 border border-slate-800 rounded-xl text-sm text-slate-200 placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 transition-all">
                @error('deadline')
                    <p class="text-red-400 text-xs mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Job Description -->
            <div>
                <label for="description" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Deskripsi Lengkap & Kriteria Pekerjaan</label>
                <textarea name="description" id="description" rows="8" required placeholder="Tuliskan deskripsi pekerjaan, tugas, tanggung jawab, serta kualifikasi yang dibutuhkan..."
                    class="block w-full px-4 py-3 bg-slate-950 border border-slate-800 rounded-xl text-sm text-slate-200 placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 transition-all">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-red-400 text-xs mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <button type="submit" class="glow-button w-full py-3 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white rounded-xl text-sm font-semibold shadow-lg shadow-indigo-600/15 focus:outline-none transition-all">
                Terbitkan Lowongan Pekerjaan
            </button>
        </form>
    </div>
</div>
@endsection
