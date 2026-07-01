<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\JobListing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HrDashboardController extends Controller
{
    public function index()
    {
        $jobListings = JobListing::where('created_by', Auth::id())
            ->withCount('applications')
            ->orderBy('created_at', 'desc')
            ->get();

        // Hitung statistik sederhana
        $totalJobs = $jobListings->count();
        $activeJobs = $jobListings->where('status', 'published')->count();
        
        $totalApplications = Application::whereIn('job_listing_id', $jobListings->pluck('id'))->count();
        $pendingApplications = Application::whereIn('job_listing_id', $jobListings->pluck('id'))
            ->where('status', 'submitted')
            ->count();

        return view('hr.dashboard', compact('jobListings', 'totalJobs', 'activeJobs', 'totalApplications', 'pendingApplications'));
    }

    public function create()
    {
        return view('hr.jobs.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'type'        => ['required', 'in:full_time,part_time,contract,internship'],
            'salary_min'  => ['nullable', 'integer', 'min:0'],
            'salary_max'  => ['nullable', 'integer', 'min:0', 'gte:salary_min'],
            'deadline'    => ['nullable', 'date', 'after_or_equal:today'],
        ]);

        JobListing::create([
            'created_by'  => Auth::id(),
            'title'       => $data['title'],
            'description' => $data['description'],
            'type'        => $data['type'],
            'salary_min'  => $data['salary_min'],
            'salary_max'  => $data['salary_max'],
            'status'      => 'published',
            'deadline'    => $data['deadline'],
        ]);

        return redirect()->route('hr.dashboard')->with('success', 'Lowongan pekerjaan baru berhasil diterbitkan!');
    }

    public function showApplications($jobId)
    {
        $job = JobListing::where('id', $jobId)
            ->where('created_by', Auth::id())
            ->firstOrFail();

        $applications = $job->applications()
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('hr.applications.index', compact('job', 'applications'));
    }

    public function updateApplicationStatus(Request $request, $appId)
    {
        $application = Application::findOrFail($appId);

        // Pastikan lowongan ini dibuat oleh HR yang sedang login
        if ($application->jobListing->created_by !== Auth::id()) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengelola lamaran ini.');
        }

        $request->validate([
            'status'         => ['required', 'in:reviewing,shortlisted,interview,offered,hired,rejected'],
            'hr_notes'       => ['nullable', 'string', 'max:2000'],
            'public_message' => ['nullable', 'string', 'max:2000'],
        ]);

        $newStatus = $request->input('status');

        if (!$application->canTransitionTo($newStatus)) {
            return redirect()->back()->with('error', "Lamaran tidak dapat diubah ke status '{$newStatus}' karena sudah berada di status terminal.");
        }

        $application->update([
            'status'         => $newStatus,
            'hr_notes'       => $request->input('hr_notes'),
            'public_message' => $request->input('public_message'),
        ]);

        return redirect()->back()->with('success', 'Status lamaran pelamar berhasil diperbarui!');
    }
}
