<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JobListing;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $query = JobListing::with(['company', 'category', 'user']);

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $jobs = $query->latest()->paginate(15)->withQueryString();

        return view('front.admin.jobs', compact('jobs'));
    }

    public function approve($id)
    {
        $job = JobListing::findOrFail($id);
        $job->update(['is_approved' => true, 'status' => 'active']);

        return redirect()->back()->with('success', 'Job approved successfully.');
    }

    public function reject($id)
    {
        $job = JobListing::findOrFail($id);
        $job->update(['is_approved' => false, 'status' => 'inactive']);

        return redirect()->back()->with('success', 'Job rejected.');
    }

    public function destroy($id)
    {
        $job = JobListing::findOrFail($id);
        $job->delete();

        return redirect()->back()->with('success', 'Job deleted successfully.');
    }
}
