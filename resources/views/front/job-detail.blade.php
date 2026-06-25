@extends('front.layouts.app')

@section('main')
<section class="section-5 bg-2">
    <div class="container py-5">

        {{-- Breadcrumb --}}
        <nav aria-label="breadcrumb" class="rounded-3 p-3 mb-4">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('front.jobs') }}">Find Jobs</a></li>
                <li class="breadcrumb-item active">{{ $job->title }}</li>
            </ol>
        </nav>

        <div class="row">
            {{-- Main content --}}
            <div class="col-lg-8">
                <div class="card border-0 shadow mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-start gap-3 mb-3">
                            @if($job->company && $job->company->logo)
                                <img src="{{ asset('company_logos/' . $job->company->logo) }}"
                                     alt="{{ $job->company->name }}" class="rounded" style="width:72px;height:72px;object-fit:contain;border:1px solid #eee;padding:4px;">
                            @else
                                <div class="bg-light border rounded d-flex align-items-center justify-content-center" style="width:72px;height:72px;">
                                    <i class="fa fa-building fa-2x text-muted"></i>
                                </div>
                            @endif
                            <div>
                                <h1 class="h3 mb-1">{{ $job->title }}</h1>
                                <p class="mb-1 text-muted">{{ $job->company->name ?? 'Company' }}</p>
                                <span class="badge bg-success">{{ ucfirst(str_replace('-',' ',$job->job_type)) }}</span>
                                @if($job->deadline)
                                    <span class="badge bg-{{ $job->deadline->isPast() ? 'danger' : 'warning text-dark' }} ms-1">
                                        Deadline: {{ $job->deadline->format('d M Y') }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-sm-6 col-md-3 mb-2">
                                <div class="border rounded p-3 text-center">
                                    <i class="fa fa-map-marker fa-lg text-primary mb-1 d-block"></i>
                                    <small class="text-muted">Location</small>
                                    <p class="mb-0 fw-semibold small">{{ $job->location }}</p>
                                </div>
                            </div>
                            @if($job->salary_min || $job->salary_max)
                            <div class="col-sm-6 col-md-3 mb-2">
                                <div class="border rounded p-3 text-center">
                                    <i class="fa fa-usd fa-lg text-primary mb-1 d-block"></i>
                                    <small class="text-muted">Salary</small>
                                    <p class="mb-0 fw-semibold small">
                                        {{ $job->salary_min ? number_format($job->salary_min) : '' }}
                                        {{ ($job->salary_min && $job->salary_max) ? ' – ' : '' }}
                                        {{ $job->salary_max ? number_format($job->salary_max) : '' }}
                                    </p>
                                </div>
                            </div>
                            @endif
                            @if($job->experience)
                            <div class="col-sm-6 col-md-3 mb-2">
                                <div class="border rounded p-3 text-center">
                                    <i class="fa fa-star fa-lg text-primary mb-1 d-block"></i>
                                    <small class="text-muted">Experience</small>
                                    <p class="mb-0 fw-semibold small">{{ $job->experience }}</p>
                                </div>
                            </div>
                            @endif
                            <div class="col-sm-6 col-md-3 mb-2">
                                <div class="border rounded p-3 text-center">
                                    <i class="fa fa-users fa-lg text-primary mb-1 d-block"></i>
                                    <small class="text-muted">Vacancies</small>
                                    <p class="mb-0 fw-semibold small">{{ $job->vacancies }}</p>
                                </div>
                            </div>
                        </div>

                        <h4 class="mb-3">Job Description</h4>
                        <div class="text-muted mb-4">{!! nl2br(e($job->description)) !!}</div>

                        @if($job->requirements)
                        <h4 class="mb-3">Requirements</h4>
                        <div class="text-muted">{!! nl2br(e($job->requirements)) !!}</div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="col-lg-4">
                {{-- Apply / Save card --}}
                @auth
                    @if(Auth::user()->isCandidate())
                    <div class="card border-0 shadow mb-4">
                        <div class="card-body p-4">
                            @if($hasApplied)
                                <div class="alert alert-success mb-3"><i class="fa fa-check-circle me-2"></i>You have already applied!</div>
                            @else
                                <h5 class="mb-3">Apply for this Job</h5>
                                <form action="{{ route('candidate.job.apply', $job->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="mb-1">Cover Letter (optional)</label>
                                        <textarea name="cover_letter" class="form-control" rows="4"
                                                  placeholder="Why are you a great fit?">{{ old('cover_letter') }}</textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label class="mb-1">Upload Resume (PDF/DOC)</label>
                                        <input type="file" name="resume" class="form-control" accept=".pdf,.doc,.docx">
                                        @if(Auth::user()->candidateProfile && Auth::user()->candidateProfile->resume)
                                            <small class="text-muted">Or leave blank to use your saved resume.</small>
                                        @endif
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="fa fa-paper-plane me-1"></i> Submit Application
                                    </button>
                                </form>
                            @endif

                            <hr>
                            @if($isSaved)
                                <form action="{{ route('candidate.job.unsave', $job->id) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger w-100">
                                        <i class="fa fa-heart me-1"></i> Unsave Job
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('candidate.job.save', $job->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-secondary w-100">
                                        <i class="fa fa-heart-o me-1"></i> Save Job
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                    @endif
                @else
                    <div class="card border-0 shadow mb-4">
                        <div class="card-body p-4 text-center">
                            <p class="mb-3">Login to apply or save this job</p>
                            <a href="{{ route('account.login') }}" class="btn btn-primary w-100 mb-2">Login to Apply</a>
                            <a href="{{ route('account.registration') }}" class="btn btn-outline-primary w-100">Register</a>
                        </div>
                    </div>
                @endauth

                {{-- Company info --}}
                @if($job->company)
                <div class="card border-0 shadow mb-4">
                    <div class="card-body p-4">
                        <h5 class="mb-3">About the Company</h5>
                        <p class="fw-semibold mb-1">{{ $job->company->name }}</p>
                        @if($job->company->website)
                            <p class="mb-1"><i class="fa fa-globe me-1 text-primary"></i>
                                <a href="{{ $job->company->website }}" target="_blank" class="text-truncate">{{ $job->company->website }}</a>
                            </p>
                        @endif
                        @if($job->company->location)
                            <p class="mb-1"><i class="fa fa-map-marker me-1 text-primary"></i> {{ $job->company->location }}</p>
                        @endif
                        @if($job->company->description)
                            <p class="text-muted small mt-2">{{ Str::limit($job->company->description, 150) }}</p>
                        @endif
                    </div>
                </div>
                @endif

                <div class="card border-0 shadow mb-4">
                    <div class="card-body p-4">
                        <h5 class="mb-3">Job Overview</h5>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2"><i class="fa fa-tag me-2 text-primary"></i><strong>Category:</strong> {{ $job->category->name ?? 'N/A' }}</li>
                            <li class="mb-2"><i class="fa fa-clock-o me-2 text-primary"></i><strong>Type:</strong> {{ ucfirst(str_replace('-',' ',$job->job_type)) }}</li>
                            @if($job->deadline)
                            <li class="mb-2"><i class="fa fa-calendar me-2 text-primary"></i><strong>Deadline:</strong> {{ $job->deadline->format('d M Y') }}</li>
                            @endif
                            <li class="mb-0"><i class="fa fa-clock-o me-2 text-primary"></i><strong>Posted:</strong> {{ $job->created_at->diffForHumans() }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
