<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\JobListing;
use App\Models\JobApplication;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $company = $user->company;

        $totalJobs       = $company ? JobListing::where('company_id', $company->id)->count() : 0;
        $totalApplicants = $company
            ? JobApplication::whereIn('job_id', JobListing::where('company_id', $company->id)->pluck('id'))->count()
            : 0;

        $recentJobs = $company
            ? JobListing::where('company_id', $company->id)->latest()->take(5)->get()
            : collect();

        return view('front.employer.dashboard', compact(
            'company', 'totalJobs', 'totalApplicants', 'recentJobs'
        ));
    }
}
