<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use App\Models\User;
use Illuminate\Support\Facades\File;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Str;

class AccountController extends Controller
{
    // Show registration form
    public function registration()
    {
        return view('front.account.registration');
    }

    // Handle registration form submission
    public function processRegistration(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'             => 'required|string|max:255',
            'email'            => 'required|email|unique:users,email',
            'password'         => 'required|min:6|same:confirm_password',
            'confirm_password' => 'required|min:6',
            'role'             => 'required|in:candidate,employer',
        ]);

        if ($validator->passes()) {
            $validated = $validator->validated();

            $user = User::create([
                'name'     => $validated['name'],
                'email'    => $validated['email'],
                'password' => bcrypt($validated['password']),
                'role'     => $validated['role'],
            ]);

            session()->flash('success', 'Registration successful. Please login.');

            if ($request->ajax()) {
                return response()->json([
                    'status'   => 'success',
                    'redirect' => route('account.login')
                ], 200);
            }

            return redirect()->route('account.login')->with('success', 'Registration successful.');
        }

        return response()->json([
            'status' => 'error',
            'errors' => $validator->errors()
        ], 422);
    }

    // Show login form
    public function login()
    {
        return view('front.account.login');
    }

    // Show forgot password form
    public function showForgotPassword()
    {
        return view('front.account.forgot-password');
    }

    // Send password reset link
    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink($request->only('email'));

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('success', 'A password reset link has been sent to your email address.');
        }

        return back()->withErrors(['email' => __($status)])->withInput();
    }

    // Show reset password form
    public function showResetPassword(string $token)
    {
        return view('front.account.reset-password', ['token' => $token]);
    }

    // Process the password reset
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token'                 => 'required',
            'email'                 => 'required|email',
            'password'              => 'required|min:6|confirmed',
            'password_confirmation' => 'required',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password'       => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('account.login')
                ->with('success', 'Your password has been reset successfully. Please login.');
        }

        return back()->withErrors(['email' => __($status)])->withInput($request->except('password'));
    }

    // Handle authentication and redirect by role
    public function authenticate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'    => 'required|email',
            'password' => 'required|min:3',
        ]);

        if ($validator->passes()) {
            if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
                $user = Auth::user();

                // Redirect based on role
                if ($user->isAdmin()) {
                    return redirect()->route('admin.dashboard');
                } elseif ($user->isEmployer()) {
                    return redirect()->route('employer.dashboard');
                } else {
                    return redirect()->route('candidate.dashboard');
                }
            } else {
                return redirect()->route('account.login')
                    ->withErrors(['email' => 'Invalid credentials. Please try again.'])
                    ->withInput($request->except('password'));
            }
        }

        return redirect()->route('account.login')
            ->withErrors($validator)
            ->withInput($request->only('email'));
    }

    // Show profile (generic – redirects to role-specific)
    public function dashboard()
    {
        return $this->redirectByRole();
    }

    public function profile()
    {
        if (!Auth::check()) {
            return redirect()->route('account.login')
                ->with('error', 'Please login to access your profile.');
        }

        return $this->redirectByRole(true);
    }

    private function redirectByRole(bool $profile = false)
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->isEmployer()) {
            return redirect()->route($profile ? 'employer.profile' : 'employer.dashboard');
        }

        return redirect()->route($profile ? 'candidate.profile' : 'candidate.dashboard');
    }

    // Update basic profile info
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [
            'name'        => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'mobile'      => 'nullable|string|max:20',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        User::where('id', $user->id)->update([
            'name'        => $request->name,
            'designation' => $request->designation,
            'mobile'      => $request->mobile,
        ]);

        return redirect()->back()->with('success', 'Profile updated successfully.');
    }

    // Change password
    public function changePassword(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [
            'old_password'     => 'required',
            'new_password'     => 'required|min:6|same:confirm_password',
            'confirm_password' => 'required|min:6',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        if (!Hash::check($request->old_password, $user->password)) {
            return redirect()->back()
                ->withErrors(['old_password' => 'Current password is incorrect.'])
                ->withInput();
        }

        User::where('id', $user->id)->update([
            'password' => bcrypt($request->new_password),
        ]);

        return redirect()->back()->with('success', 'Password changed successfully.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('account.login')->with('success', 'Logged out successfully.');
    }

    // Handle profile picture update (AJAX)
    public function updateProfilePic(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($validator->passes()) {
            $image = $request->image;
            $ext = $image->getClientOriginalExtension();
            $imageName = $user->id . '-' . time() . '.' . $ext;

            if (!File::exists(public_path('profile_pics'))) {
                File::makeDirectory(public_path('profile_pics'), 0755, true);
            }

            if ($user->image) {
                File::delete(public_path('profile_pics/' . $user->image));
            }

            $image->move(public_path('profile_pics'), $imageName);

            User::where('id', $user->id)->update(['image' => $imageName]);

            session()->flash('success', 'Profile picture updated successfully.');

            return response()->json([
                'status'  => true,
                'message' => 'Profile picture updated successfully.'
            ]);
        }

        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ]);
    }
}
