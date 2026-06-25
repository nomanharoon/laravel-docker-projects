<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\JobListing;
use App\Models\Company;
use App\Models\JobApplication;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers        = User::count();
        $totalJobs         = JobListing::count();
        $totalCompanies    = Company::count();
        $totalApplications = JobApplication::count();
        $pendingJobs       = JobListing::where('is_approved', false)->count();

        $recentUsers = User::latest()->take(5)->get();
        $recentJobs  = JobListing::with('company')->latest()->take(5)->get();

        return view('front.admin.dashboard', compact(
            'totalUsers', 'totalJobs', 'totalCompanies',
            'totalApplications', 'pendingJobs',
            'recentUsers', 'recentJobs'
        ));
    }
}
