<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JobApplication;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $query = JobApplication::with(['job.company', 'user']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $applications = $query->latest()->paginate(15)->withQueryString();

        return view('front.admin.applications', compact('applications'));
    }
}
