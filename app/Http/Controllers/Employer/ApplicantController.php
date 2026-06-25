<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\JobApplication;
use App\Models\JobListing;

class ApplicantController extends Controller
{
    // List applicants for a specific job
    public function index($jobId)
    {
        $user = Auth::user();
        $job  = JobListing::where('id', $jobId)->where('user_id', $user->id)->firstOrFail();

        $applications = JobApplication::where('job_id', $jobId)
            ->with('user.candidateProfile')
            ->latest()
            ->paginate(15);

        return view('front.employer.applicants', compact('job', 'applications'));
    }

    // Update application status
    public function updateStatus(Request $request, $applicationId)
    {
        $user        = Auth::user();
        $application = JobApplication::findOrFail($applicationId);

        // Verify the job belongs to this employer
        $job = JobListing::where('id', $application->job_id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $request->validate([
            'status' => 'required|in:pending,shortlisted,rejected,hired',
        ]);

        $application->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Application status updated.');
    }
}
