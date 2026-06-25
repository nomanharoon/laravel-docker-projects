@extends('front.layouts.app')

@section('main')
<section class="section-5 bg-2">
    <div class="container py-5">
        <nav aria-label="breadcrumb" class="rounded-3 p-3 mb-4">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active">My Profile</li>
            </ol>
        </nav>
        <div class="row">
            <div class="col-lg-3">
                @include('front.layouts.leftbar')
            </div>
            <div class="col-lg-9">

                {{-- Session Alerts --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fa fa-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fa fa-exclamation-circle me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- Profile Information --}}
                <div class="card border-0 shadow mb-4">
                    <div class="card-body p-4">
                        <h4 class="mb-4"><i class="fa fa-user-circle me-2 text-primary"></i>Profile Information</h4>

                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('candidate.profile.update') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                                    <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
                                           value="{{ old('name', $user->name) }}" placeholder="Your full name">
                                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Email Address</label>
                                    <input type="email" class="form-control bg-light" value="{{ $user->email }}" disabled>
                                    <small class="text-muted">Email cannot be changed here.</small>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="designation" class="form-label fw-semibold">Job Title / Designation</label>
                                    <input type="text" id="designation" name="designation" class="form-control @error('designation') is-invalid @enderror"
                                           value="{{ old('designation', $user->designation) }}" placeholder="e.g. Software Engineer">
                                    @error('designation')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="mobile" class="form-label fw-semibold">Mobile Number</label>
                                    <input type="text" id="mobile" name="mobile" class="form-control @error('mobile') is-invalid @enderror"
                                           value="{{ old('mobile', $user->mobile) }}" placeholder="+1 234 567 8900">
                                    @error('mobile')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="bio" class="form-label fw-semibold">Professional Bio</label>
                                <textarea id="bio" name="bio" rows="4" class="form-control @error('bio') is-invalid @enderror"
                                          placeholder="A brief summary about yourself, your experience and career goals...">{{ old('bio', $profile->bio) }}</textarea>
                                @error('bio')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-3">
                                <label for="skills" class="form-label fw-semibold">Key Skills</label>
                                <input type="text" id="skills" name="skills" class="form-control @error('skills') is-invalid @enderror"
                                       value="{{ old('skills', $profile->skills) }}" placeholder="e.g. PHP, Laravel, JavaScript, MySQL">
                                <small class="text-muted">Separate skills with commas.</small>
                                @error('skills')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="experience" class="form-label fw-semibold">Years of Experience</label>
                                    <input type="text" id="experience" name="experience" class="form-control @error('experience') is-invalid @enderror"
                                           value="{{ old('experience', $profile->experience) }}" placeholder="e.g. 3 years, Fresher">
                                    @error('experience')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="education" class="form-label fw-semibold">Education</label>
                                <textarea id="education" name="education" rows="3" class="form-control @error('education') is-invalid @enderror"
                                          placeholder="e.g. B.Sc Computer Science, University of XYZ, 2020">{{ old('education', $profile->education) }}</textarea>
                                @error('education')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="fa fa-save me-2"></i>Save Profile
                                </button>
                                <a href="{{ route('candidate.dashboard') }}" class="btn btn-outline-secondary px-4">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Resume Upload --}}
                <div class="card border-0 shadow mb-4">
                    <div class="card-body p-4">
                        <h4 class="mb-4"><i class="fa fa-file-pdf-o me-2 text-danger"></i>Resume / CV</h4>

                        @if($profile->resume)
                            <div class="alert alert-success d-flex align-items-center justify-content-between mb-3">
                                <div>
                                    <i class="fa fa-check-circle me-2"></i>
                                    <strong>Resume uploaded:</strong>
                                    <a href="{{ asset('storage/' . $profile->resume) }}" target="_blank" class="ms-2">
                                        <i class="fa fa-download me-1"></i>Download Current Resume
                                    </a>
                                </div>
                            </div>
                        @else
                            <div class="alert alert-info mb-3">
                                <i class="fa fa-info-circle me-2"></i>No resume uploaded yet. Upload a resume to improve your applications.
                            </div>
                        @endif

                        <form action="{{ route('candidate.profile.resume') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label for="resume" class="form-label fw-semibold">
                                    {{ $profile->resume ? 'Replace Resume' : 'Upload Resume' }}
                                </label>
                                <input type="file" id="resume" name="resume" class="form-control @error('resume') is-invalid @enderror"
                                       accept=".pdf,.doc,.docx">
                                <small class="text-muted">Accepted formats: PDF, DOC, DOCX. Max size: 5MB.</small>
                                @error('resume')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <button type="submit" class="btn btn-success px-4">
                                <i class="fa fa-upload me-2"></i>Upload Resume
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Change Password --}}
                <div class="card border-0 shadow mb-4">
                    <div class="card-body p-4">
                        <h4 class="mb-4"><i class="fa fa-lock me-2 text-warning"></i>Change Password</h4>
                        <form action="{{ route('account.changePassword') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="old_password" class="form-label fw-semibold">Current Password <span class="text-danger">*</span></label>
                                    <input type="password" id="old_password" name="old_password"
                                           class="form-control @error('old_password') is-invalid @enderror"
                                           placeholder="Enter current password">
                                    @error('old_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="new_password" class="form-label fw-semibold">New Password <span class="text-danger">*</span></label>
                                    <input type="password" id="new_password" name="new_password"
                                           class="form-control @error('new_password') is-invalid @enderror"
                                           placeholder="Min 6 characters">
                                    @error('new_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="confirm_password" class="form-label fw-semibold">Confirm Password <span class="text-danger">*</span></label>
                                    <input type="password" id="confirm_password" name="confirm_password"
                                           class="form-control" placeholder="Repeat new password">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-warning px-4">
                                <i class="fa fa-key me-2"></i>Change Password
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection
