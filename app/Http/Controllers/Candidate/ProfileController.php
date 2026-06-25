<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\CandidateProfile;

class ProfileController extends Controller
{
    public function show()
    {
        $user    = Auth::user();
        $profile = CandidateProfile::firstOrCreate(['user_id' => $user->id]);

        return view('front.candidate.profile', compact('user', 'profile'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'        => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'mobile'      => 'nullable|string|max:20',
            'bio'         => 'nullable|string|max:1000',
            'skills'      => 'nullable|string|max:1000',
            'experience'  => 'nullable|string|max:255',
            'education'   => 'nullable|string|max:1000',
        ]);

        User::where('id', $user->id)->update([
            'name'        => $request->name,
            'designation' => $request->designation,
            'mobile'      => $request->mobile,
        ]);

        CandidateProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'bio'        => $request->bio,
                'skills'     => $request->skills,
                'experience' => $request->experience,
                'education'  => $request->education,
            ]
        );

        return redirect()->back()->with('success', 'Profile updated successfully.');
    }

    public function uploadResume(Request $request)
    {
        $request->validate([
            'resume' => 'required|file|mimes:pdf,doc,docx|max:5120',
        ]);

        $user = Auth::user();
        $path = $request->file('resume')->store('resumes', 'public');

        CandidateProfile::updateOrCreate(
            ['user_id' => $user->id],
            ['resume' => $path]
        );

        return redirect()->back()->with('success', 'Resume uploaded successfully.');
    }
}
