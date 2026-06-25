<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Company;

class CompanyController extends Controller
{
    public function index(Request $request)
    {
        $query = Company::with('user');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $companies = $query->latest()->paginate(15)->withQueryString();

        return view('front.admin.companies', compact('companies'));
    }

    public function approve($id)
    {
        Company::findOrFail($id)->update(['is_approved' => true]);
        return redirect()->back()->with('success', 'Company approved.');
    }

    public function destroy($id)
    {
        Company::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Company deleted.');
    }
}
