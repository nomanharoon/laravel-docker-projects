@extends('front.layouts.app')

@section('main')
<section class="section-5 bg-2">
    <div class="container py-5">
        <nav aria-label="breadcrumb" class="rounded-3 p-3 mb-4">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active">Employer Dashboard</li>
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

                {{-- Company Setup Notice --}}
                @if(!$company)
                    <div class="alert alert-warning d-flex align-items-center justify-content-between mb-4">
                        <div>
                            <i class="fa fa-exclamation-triangle me-2"></i>
                            <strong>Company profile not set up!</strong>
                            You need to create a company profile before you can post jobs.
                        </div>
                        <a href="{{ route('employer.company') }}" class="btn btn-warning btn-sm ms-3 text-nowrap">
                            <i class="fa fa-building me-1"></i>Set Up Company
                        </a>
                    </div>
                @endif

                {{-- Stats Cards --}}
                <div class="row mb-4">
                    <div class="col-sm-6 mb-3">
                        <div class="card border-0 shadow text-center p-4 h-100">
                            <i class="fa fa-briefcase fa-2x text-primary mb-2"></i>
                            <h2 class="mb-0 fw-bold">{{ $totalJobs }}</h2>
                            <p class="text-muted mb-0">Total Jobs Posted</p>
                        </div>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <div class="card border-0 shadow text-center p-4 h-100">
                            <i class="fa fa-users fa-2x text-success mb-2"></i>
                            <h2 class="mb-0 fw-bold">{{ $totalApplicants }}</h2>
                            <p class="text-muted mb-0">Total Applicants</p>
                        </div>
                    </div>
                </div>

                {{-- Quick Actions --}}
                <div class="card border-0 shadow mb-4">
                    <div class="card-body p-4">
                        <h5 class="mb-3"><i class="fa fa-bolt me-2 text-warning"></i>Quick Actions</h5>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('employer.jobs.create') }}" class="btn btn-primary">
                                <i class="fa fa-plus me-1"></i>Post a New Job
                            </a>
                            <a href="{{ route('employer.jobs') }}" class="btn btn-outline-primary">
                                <i class="fa fa-list me-1"></i>My Job Listings
                            </a>
                            <a href="{{ route('employer.company') }}" class="btn btn-outline-secondary">
                                <i class="fa fa-building me-1"></i>Company Profile
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Company Info --}}
                @if($company)
                <div class="card border-0 shadow mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            @if($company->logo)
                                <img src="{{ asset('company_logos/' . $company->logo) }}" alt="{{ $company->name }}"
                                     class="rounded me-3" style="width:60px;height:60px;object-fit:contain;">
                            @else
                                <div class="bg-light rounded d-flex align-items-center justify-content-center me-3"
                                     style="width:60px;height:60px;">
                                    <i class="fa fa-building fa-2x text-muted"></i>
                                </div>
                            @endif
                            <div>
                                <h5 class="mb-0">{{ $company->name }}</h5>
                                @if($company->location)
                                    <small class="text-muted"><i class="fa fa-map-marker me-1"></i>{{ $company->location }}</small>
                                @endif
                            </div>
                            <a href="{{ route('employer.company') }}" class="btn btn-sm btn-outline-primary ms-auto">
                                <i class="fa fa-pencil me-1"></i>Edit Profile
                            </a>
                        </div>
                        @if($company->website)
                            <p class="mb-0 small"><i class="fa fa-globe me-2 text-primary"></i>
                                <a href="{{ $company->website }}" target="_blank">{{ $company->website }}</a>
                            </p>
                        @endif
                    </div>
                </div>
                @endif

                {{-- Recent Job Listings --}}
                <div class="card border-0 shadow mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0"><i class="fa fa-briefcase me-2 text-primary"></i>Recent Job Listings</h5>
                            <a href="{{ route('employer.jobs') }}" class="btn btn-sm btn-outline-primary">View All</a>
                        </div>
                        @if($recentJobs->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Job Title</th>
                                        <th>Type</th>
                                        <th>Status</th>
                                        <th>Posted</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentJobs as $job)
                                    <tr>
                                        <td class="fw-semibold">{{ $job->title }}</td>
                                        <td>
                                            <span class="badge bg-light text-dark border">
                                                {{ ucfirst(str_replace('-',' ', $job->job_type)) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $job->status === 'active' ? 'success' : 'secondary' }}">
                                                {{ ucfirst($job->status) }}
                                            </span>
                                        </td>
                                        <td class="text-muted small">{{ $job->created_at->format('d M Y') }}</td>
                                        <td>
                                            <a href="{{ route('employer.jobs.edit', $job->id) }}" class="btn btn-xs btn-sm btn-outline-primary me-1">
                                                <i class="fa fa-pencil"></i>
                                            </a>
                                            <a href="{{ route('employer.applicants', $job->id) }}" class="btn btn-sm btn-outline-success">
                                                <i class="fa fa-users"></i> Applicants
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @else
                            <div class="text-center py-4 text-muted">
                                <i class="fa fa-briefcase fa-2x mb-2 d-block"></i>
                                No jobs posted yet.
                                <a href="{{ route('employer.jobs.create') }}" class="d-block mt-2 btn btn-primary btn-sm">Post Your First Job</a>
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection
