<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\JobApplication;
use App\Models\SavedJob;
use App\Models\JobListing;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $totalApplications = JobApplication::where('user_id', $user->id)->count();
        $savedJobs         = SavedJob::where('user_id', $user->id)->count();
        $recentApplications = JobApplication::where('user_id', $user->id)
            ->with(['job.company'])
            ->latest()
            ->take(5)
            ->get();

        return view('front.candidate.dashboard', compact(
            'totalApplications',
            'savedJobs',
            'recentApplications'
        ));
    }
}
