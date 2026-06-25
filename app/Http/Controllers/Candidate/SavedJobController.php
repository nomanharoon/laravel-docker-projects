<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\SavedJob;

class SavedJobController extends Controller
{
    public function index()
    {
        $savedJobs = SavedJob::where('user_id', Auth::id())
            ->with(['job.company', 'job.category'])
            ->latest()
            ->paginate(9);

        return view('front.candidate.saved-jobs', compact('savedJobs'));
    }
}
