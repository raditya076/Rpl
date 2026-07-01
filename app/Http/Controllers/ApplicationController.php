<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\JobListing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ApplicationController extends Controller
{
    public function index()
    {
        $applications = Auth::user()->applications()
            ->with('jobListing')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('applications.index', compact('applications'));
    }

    public function store(Request $request, $jobId)
    {
        $job = JobListing::findOrFail($jobId);

        // Cek apakah lowongan sudah tutup atau kedaluwarsa
        if ($job->status === 'closed' || $job->is_expired) {
            return redirect()->back()->with('error', 'Lowongan pekerjaan ini telah ditutup atau kedaluwarsa.');
        }

        // Cek apakah pelamar sudah pernah melamar lowongan ini
        $alreadyApplied = Application::where('job_listing_id', $jobId)
            ->where('user_id', Auth::id())
            ->exists();

        if ($alreadyApplied) {
            return redirect()->back()->with('error', 'Anda sudah mengirimkan lamaran untuk pekerjaan ini.');
        }

        $request->validate([
            'cv'              => ['required', 'file', 'mimes:pdf', 'max:2048'], // PDF maks 2MB
            'cover_letter'    => ['nullable', 'string', 'max:5000'],
            'expected_salary' => ['nullable', 'integer', 'min:1'],
        ]);

        if ($request->hasFile('cv')) {
            $file = $request->file('cv');
            // Simpan ke storage local/public
            $path = $file->store('cvs', 'public');

            Application::create([
                'job_listing_id'   => $job->id,
                'user_id'          => Auth::id(),
                'cv_path'          => $path,
                'cv_original_name' => $file->getClientOriginalName(),
                'cover_letter'     => $request->input('cover_letter'),
                'expected_salary'  => $request->input('expected_salary'),
                'status'           => 'submitted',
            ]);

            return redirect()->route('applications.index')->with('success', 'Lamaran Anda berhasil dikirim!');
        }

        return redirect()->back()->with('error', 'Gagal mengunggah berkas CV.');
    }
}
