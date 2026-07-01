<?php

namespace App\Http\Controllers;

use App\Models\JobListing;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $query = JobListing::where('status', 'published');

        // Filter search
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter type
        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        // Urutkan berdasarkan lowongan terbaru
        $jobs = $query->orderBy('created_at', 'desc')->get();

        return view('jobs.index', compact('jobs'));
    }

    public function show($id)
    {
        $job = JobListing::findOrFail($id);

        return view('jobs.show', compact('job'));
    }
}
