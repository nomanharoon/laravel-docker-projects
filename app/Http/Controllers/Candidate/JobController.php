<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\JobListing;
use App\Models\JobCategory;
use App\Models\JobApplication;
use App\Models\SavedJob;

class JobController extends Controller
{
    // Browse & filter jobs
    public function index(Request $request)
    {
        $query = JobListing::with(['company', 'category'])
            ->where('status', 'active')
            ->where('is_approved', true);

        if ($request->filled('keyword')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->keyword . '%')
                  ->orWhere('description', 'like', '%' . $request->keyword . '%');
            });
        }

        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('job_type')) {
            $query->where('job_type', $request->job_type);
        }

        if ($request->filled('sort') && $request->sort === 'oldest') {
            $query->oldest();
        } else {
            $query->latest();
        }

        $jobs = $query->paginate(9)->withQueryString();
        $categories = JobCategory::all();

        return view('front.jobs', compact('jobs', 'categories'));
    }

    // Job detail
    public function show($id)
    {
        $job = JobListing::with(['company', 'category', 'user'])->findOrFail($id);
        $user = Auth::user();

        $hasApplied = false;
        $isSaved    = false;

        if ($user) {
            $hasApplied = JobApplication::where('job_id', $id)
                ->where('user_id', $user->id)->exists();
            $isSaved = SavedJob::where('job_id', $id)
                ->where('user_id', $user->id)->exists();
        }

        return view('front.job-detail', compact('job', 'hasApplied', 'isSaved'));
    }

    // Apply for a job
    public function apply(Request $request, $id)
    {
        $user = Auth::user();

        $already = JobApplication::where('job_id', $id)
            ->where('user_id', $user->id)->exists();

        if ($already) {
            return redirect()->back()->with('error', 'You have already applied to this job.');
        }

        $request->validate([
            'cover_letter' => 'nullable|string|max:2000',
            'resume'       => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ]);

        $resumePath = null;
        if ($request->hasFile('resume')) {
            $resumePath = $request->file('resume')->store('resumes', 'public');
        } elseif ($user->candidateProfile && $user->candidateProfile->resume) {
            $resumePath = $user->candidateProfile->resume;
        }

        JobApplication::create([
            'job_id'       => $id,
            'user_id'      => $user->id,
            'cover_letter' => $request->cover_letter,
            'resume'       => $resumePath,
            'status'       => 'pending',
        ]);

        return redirect()->back()->with('success', 'Application submitted successfully!');
    }

    // Save a job
    public function saveJob($id)
    {
        $user = Auth::user();

        SavedJob::firstOrCreate([
            'job_id'  => $id,
            'user_id' => $user->id,
        ]);

        return redirect()->back()->with('success', 'Job saved successfully.');
    }

    // Unsave a job
    public function unsaveJob($id)
    {
        SavedJob::where('job_id', $id)
            ->where('user_id', Auth::id())
            ->delete();

        return redirect()->back()->with('success', 'Job removed from saved list.');
    }
}
