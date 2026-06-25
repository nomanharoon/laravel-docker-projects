<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\JobListing;
use App\Models\JobCategory;

class JobController extends Controller
{
    public function index()
    {
        $user    = Auth::user();
        $company = $user->company;

        if (!$company) {
            return redirect()->route('employer.company')->with('error', 'Please set up your company profile first.');
        }

        $jobs = JobListing::where('company_id', $company->id)
            ->with('category')
            ->latest()
            ->paginate(10);

        return view('front.employer.jobs', compact('jobs', 'company'));
    }

    public function create()
    {
        $user    = Auth::user();
        $company = $user->company;

        if (!$company) {
            return redirect()->route('employer.company')->with('error', 'Please set up your company profile first.');
        }

        $categories = JobCategory::all();
        return view('front.employer.post-job', compact('categories'));
    }

    public function store(Request $request)
    {
        $user    = Auth::user();
        $company = $user->company;

        if (!$company) {
            return redirect()->route('employer.company')->with('error', 'Please create a company profile first.');
        }

        $request->validate([
            'title'       => 'required|string|max:255',
            'category_id' => 'required|exists:job_categories,id',
            'description' => 'required|string',
            'location'    => 'required|string|max:255',
            'job_type'    => 'required|in:full-time,part-time,freelance,remote',
            'salary_min'  => 'nullable|numeric|min:0',
            'salary_max'  => 'nullable|numeric|min:0',
            'experience'  => 'nullable|string|max:100',
            'vacancies'   => 'nullable|integer|min:1',
            'deadline'    => 'nullable|date|after:today',
            'requirements'=> 'nullable|string',
        ]);

        JobListing::create([
            'user_id'      => $user->id,
            'company_id'   => $company->id,
            'category_id'  => $request->category_id,
            'title'        => $request->title,
            'description'  => $request->description,
            'requirements' => $request->requirements,
            'location'     => $request->location,
            'job_type'     => $request->job_type,
            'salary_min'   => $request->salary_min,
            'salary_max'   => $request->salary_max,
            'experience'   => $request->experience,
            'vacancies'    => $request->vacancies ?? 1,
            'deadline'     => $request->deadline,
            'status'       => 'active',
            'is_approved'  => true,
        ]);

        return redirect()->route('employer.jobs')->with('success', 'Job posted successfully!');
    }

    public function edit($id)
    {
        $user = Auth::user();
        $job  = JobListing::where('id', $id)->where('user_id', $user->id)->firstOrFail();
        $categories = JobCategory::all();

        return view('front.employer.edit-job', compact('job', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $user = Auth::user();
        $job  = JobListing::where('id', $id)->where('user_id', $user->id)->firstOrFail();

        $request->validate([
            'title'       => 'required|string|max:255',
            'category_id' => 'required|exists:job_categories,id',
            'description' => 'required|string',
            'location'    => 'required|string|max:255',
            'job_type'    => 'required|in:full-time,part-time,freelance,remote',
            'salary_min'  => 'nullable|numeric|min:0',
            'salary_max'  => 'nullable|numeric|min:0',
            'experience'  => 'nullable|string|max:100',
            'vacancies'   => 'nullable|integer|min:1',
            'deadline'    => 'nullable|date',
            'requirements'=> 'nullable|string',
            'status'      => 'required|in:active,inactive',
        ]);

        $job->update($request->only([
            'title', 'category_id', 'description', 'requirements',
            'location', 'job_type', 'salary_min', 'salary_max',
            'experience', 'vacancies', 'deadline', 'status',
        ]));

        return redirect()->route('employer.jobs')->with('success', 'Job updated successfully!');
    }

    public function destroy($id)
    {
        $user = Auth::user();
        $job  = JobListing::where('id', $id)->where('user_id', $user->id)->firstOrFail();
        $job->delete();

        return redirect()->route('employer.jobs')->with('success', 'Job deleted successfully.');
    }
}
