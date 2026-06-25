<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\JobApplication;

class ApplicationController extends Controller
{
    public function index()
    {
        $applications = JobApplication::where('user_id', Auth::id())
            ->with(['job.company'])
            ->latest()
            ->paginate(10);

        return view('front.candidate.applications', compact('applications'));
    }
}
