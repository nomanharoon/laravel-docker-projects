<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use App\Models\Company;

class CompanyController extends Controller
{
    public function show()
    {
        $user    = Auth::user();
        $company = $user->company ?? new Company();

        return view('front.employer.company', compact('company'));
    }

    public function save(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'        => 'required|string|max:255',
            'website'     => 'nullable|url|max:255',
            'location'    => 'nullable|string|max:255',
            'description' => 'nullable|string|max:2000',
            'logo'        => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = [
            'user_id'     => $user->id,
            'name'        => $request->name,
            'website'     => $request->website,
            'location'    => $request->location,
            'description' => $request->description,
        ];

        if ($request->hasFile('logo')) {
            $logoDir = public_path('company_logos');
            if (!File::exists($logoDir)) {
                File::makeDirectory($logoDir, 0755, true);
            }

            // Remove old logo
            $existing = $user->company;
            if ($existing && $existing->logo) {
                File::delete(public_path('company_logos/' . $existing->logo));
            }

            $logo = $request->file('logo');
            $logoName = $user->id . '-' . time() . '.' . $logo->getClientOriginalExtension();
            $logo->move($logoDir, $logoName);
            $data['logo'] = $logoName;
        }

        Company::updateOrCreate(['user_id' => $user->id], $data);

        return redirect()->back()->with('success', 'Company profile saved successfully.');
    }
}
