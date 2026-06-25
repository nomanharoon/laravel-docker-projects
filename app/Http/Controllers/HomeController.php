<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JobListing;
use App\Models\JobCategory;

class HomeController extends Controller
{
    public function index()
    {
        $featuredJobs = JobListing::with(['company', 'category'])
            ->where('status', 'active')
            ->where('is_approved', true)
            ->latest()
            ->take(6)
            ->get();

        $latestJobs = JobListing::with(['company', 'category'])
            ->where('status', 'active')
            ->where('is_approved', true)
            ->latest()
            ->skip(6)
            ->take(6)
            ->get();

        $categories = JobCategory::withCount('jobListings')->get();

        return view('front.home', compact('featuredJobs', 'latestJobs', 'categories'));
    }

    public function jobs(Request $request)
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

        $jobs       = $query->paginate(9)->withQueryString();
        $categories = JobCategory::all();

        return view('front.jobs', compact('jobs', 'categories'));
    }

    public function welcome()
    {
        return view('welcome');
    }
}