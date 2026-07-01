@extends('layouts.app')

@section('title', 'Tinjau Pelamar - ' . $job->title)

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

<div class="space-y-6">
    <!-- Job Header Info -->
    <div class="glass-panel p-6 rounded-2xl">
        <span class="text-xs font-bold uppercase tracking-wider text-indigo-400 block mb-1">Tinjauan Pelamar Posisi</span>
        <h1 class="text-2xl font-extrabold text-white mb-2">{{ $job->title }}</h1>
        <div class="flex flex-wrap items-center text-xs text-slate-400 gap-4">
            <span class="px-2 py-0.5 rounded font-semibold bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 uppercase tracking-wider">{{ $job->type_label }}</span>
            <span>Gaji: <strong class="text-emerald-400">{{ $job->salary_range }}</strong></span>
            <span>&bull;</span>
            <span>Total Pelamar: <strong>{{ $applications->count() }} orang</strong></span>
        </div>
    </div>

    <!-- Applicants List -->
    <div class="space-y-6">
        <h2 class="text-xl font-bold text-white">Daftar Berkas Lamaran Masuk</h2>

        @forelse($applications as $app)
            <div class="glass-panel p-6 rounded-2xl shadow-lg border border-slate-800/80 space-y-6 relative overflow-hidden">
                <!-- Glowing corner border if hired -->
                @if($app->status === 'hired')
                    <div class="absolute top-0 right-0 w-24 h-24 bg-emerald-500/10 rounded-full blur-2xl"></div>
                @endif

                <!-- Applicant Profile Info -->
                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4 border-b border-slate-900/60 pb-5">
                    <div class="space-y-1">
                        <div class="flex items-center space-x-3">
                            <h3 class="text-lg font-bold text-white">{{ $app->user->name }}</h3>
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
                            <span class="text-[10px] px-2 py-0.5 rounded-full font-bold uppercase tracking-wider {{ $statusColor }}">
                                {{ $app->status_label }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-400">Email: {{ $app->user->email }} &bull; Melamar pada {{ $app->created_at->format('d M Y H:i') }}</p>
                    </div>

                    <!-- CV Download & expected salary -->
                    <div class="flex flex-wrap items-center gap-3">
                        <div class="text-xs md:text-right">
                            <span class="text-slate-500 block uppercase tracking-wider font-semibold">Ekspektasi Gaji</span>
                            <span class="text-slate-200 font-bold">
                                {{ $app->expected_salary ? 'Rp ' . number_format($app->expected_salary, 0, ',', '.') : 'Tidak dicantumkan' }}
                            </span>
                        </div>
                        <a href="{{ asset('storage/' . $app->cv_path) }}" target="_blank" class="glow-button inline-flex items-center text-xs font-bold bg-red-500/10 hover:bg-red-500 text-red-400 hover:text-white px-3.5 py-2 rounded-xl border border-red-500/20 hover:border-red-500 transition-all">
                            <svg class="h-4 w-4 mr-1.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                            Lihat CV PDF
                        </a>
                    </div>
                </div>

                <!-- Cover Letter -->
                <div>
                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block mb-2">Surat Pengantar / Cover Letter:</span>
                    <div class="bg-slate-950 p-4 rounded-xl text-xs text-slate-300 leading-relaxed max-h-40 overflow-y-auto whitespace-pre-line border border-slate-900">
                        {{ $app->cover_letter ?? 'Pelamar tidak menyertakan surat pengantar.' }}
                    </div>
                </div>

                <!-- Update Status Form -->
                <div class="border-t border-slate-900/60 pt-5">
                    @if(!$app->isEditable())
                        <div class="p-4 bg-slate-900/40 border border-slate-800 rounded-xl text-xs text-slate-500 text-center">
                            Status lamaran ini sudah di tahap akhir (**{{ $app->status_label }}**). Status pelamar tidak dapat diubah lagi.
                        </div>
                    @else
                        <form action="{{ route('hr.applications.updateStatus', $app->id) }}" method="POST" class="space-y-4">
                            @csrf
                            @method('PATCH')

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <!-- Status Select -->
                                <div>
                                    <label for="status-{{ $app->id }}" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Update Status Lamaran</label>
                                    <select name="status" id="status-{{ $app->id }}" required
                                        class="block w-full px-3 py-2 bg-slate-950 border border-slate-850 rounded-xl text-xs text-slate-300 focus:outline-none focus:border-indigo-500 transition-all">
                                        <option value="reviewing" {{ $app->status == 'reviewing' ? 'selected' : '' }}>Sedang Ditinjau (Reviewing)</option>
                                        <option value="shortlisted" {{ $app->status == 'shortlisted' ? 'selected' : '' }}>Lolos Seleksi Berkas (Shortlisted)</option>
                                        <option value="interview" {{ $app->status == 'interview' ? 'selected' : '' }}>Dipanggil Interview</option>
                                        <option value="offered" {{ $app->status == 'offered' ? 'selected' : '' }}>Penawaran Kontrak (Offered)</option>
                                        <option value="hired" {{ $app->status == 'hired' ? 'selected' : '' }}>Terima Bekerja (Hired) 🚀</option>
                                        <option value="rejected" {{ $app->status == 'rejected' ? 'selected' : '' }}>Tolak Lamaran (Rejected) ❌</option>
                                    </select>
                                </div>

                                <!-- HR Private Notes -->
                                <div>
                                    <label for="hr_notes-{{ $app->id }}" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Catatan Internal HRD (Privat)</label>
                                    <input type="text" name="hr_notes" id="hr_notes-{{ $app->id }}" value="{{ old('hr_notes', $app->hr_notes) }}" placeholder="Hanya dapat dilihat tim HRD..."
                                        class="block w-full px-3 py-2 bg-slate-950 border border-slate-850 rounded-xl text-xs text-slate-200 placeholder-slate-600 focus:outline-none focus:border-indigo-500 transition-all">
                                </div>

                                <!-- Message to Candidate -->
                                <div>
                                    <label for="public_message-{{ $app->id }}" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Pesan Untuk Kandidat (Publik)</label>
                                    <input type="text" name="public_message" id="public_message-{{ $app->id }}" value="{{ old('public_message', $app->public_message) }}" placeholder="Akan tampil di dashboard pelamar..."
                                        class="block w-full px-3 py-2 bg-slate-950 border border-slate-850 rounded-xl text-xs text-slate-200 placeholder-slate-600 focus:outline-none focus:border-indigo-500 transition-all">
                                </div>
                            </div>

                            <div class="flex justify-end">
                                <button type="submit" class="glow-button py-2 px-5 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-xs font-semibold shadow-md transition-all">
                                    Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="text-center py-16 glass-panel rounded-2xl">
                <svg class="mx-auto h-12 w-12 text-slate-600 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                <h3 class="text-lg font-bold text-slate-300 mb-1">Belum Ada Pelamar</h3>
                <p class="text-slate-500 text-sm">Belum ada kandidat yang mengajukan berkas lamaran untuk lowongan ini.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
