@extends('front.layouts.app')

@section('main')
<section class="section-5 bg-2">
    <div class="container py-5">
        <nav aria-label="breadcrumb" class="rounded-3 p-3 mb-4">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active">Admin Dashboard</li>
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

                <h4 class="mb-4"><i class="fa fa-tachometer me-2 text-primary"></i>Admin Overview</h4>

                {{-- Stats Row 1 --}}
                <div class="row mb-4">
                    <div class="col-sm-6 col-xl-3 mb-3">
                        <div class="card border-0 shadow text-center p-4 h-100">
                            <i class="fa fa-users fa-2x text-primary mb-2"></i>
                            <h2 class="mb-0 fw-bold">{{ $totalUsers }}</h2>
                            <p class="text-muted mb-2">Total Users</p>
                            <a href="{{ route('admin.users') }}" class="btn btn-outline-primary btn-sm">Manage</a>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3 mb-3">
                        <div class="card border-0 shadow text-center p-4 h-100">
                            <i class="fa fa-briefcase fa-2x text-success mb-2"></i>
                            <h2 class="mb-0 fw-bold">{{ $totalJobs }}</h2>
                            <p class="text-muted mb-2">Total Jobs</p>
                            <a href="{{ route('admin.jobs') }}" class="btn btn-outline-success btn-sm">Manage</a>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3 mb-3">
                        <div class="card border-0 shadow text-center p-4 h-100">
                            <i class="fa fa-building fa-2x text-warning mb-2"></i>
                            <h2 class="mb-0 fw-bold">{{ $totalCompanies }}</h2>
                            <p class="text-muted mb-2">Companies</p>
                            <a href="{{ route('admin.companies') }}" class="btn btn-outline-warning btn-sm">Manage</a>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3 mb-3">
                        <div class="card border-0 shadow text-center p-4 h-100">
                            <i class="fa fa-file-text fa-2x text-info mb-2"></i>
                            <h2 class="mb-0 fw-bold">{{ $totalApplications }}</h2>
                            <p class="text-muted mb-2">Applications</p>
                            <a href="{{ route('admin.applications') }}" class="btn btn-outline-info btn-sm">View</a>
                        </div>
                    </div>
                </div>

                {{-- Pending Jobs Alert --}}
                @if($pendingJobs > 0)
                <div class="alert alert-warning d-flex align-items-center justify-content-between mb-4">
                    <div>
                        <i class="fa fa-clock-o me-2"></i>
                        <strong>{{ $pendingJobs }} job(s) pending approval.</strong>
                        Review and approve or reject them.
                    </div>
                    <a href="{{ route('admin.jobs') }}" class="btn btn-warning btn-sm ms-3 text-nowrap">
                        <i class="fa fa-eye me-1"></i>Review Jobs
                    </a>
                </div>
                @endif

                {{-- Recent Users --}}
                <div class="card border-0 shadow mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0"><i class="fa fa-users me-2 text-primary"></i>Recent Users</h5>
                            <a href="{{ route('admin.users') }}" class="btn btn-sm btn-outline-primary">View All</a>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Joined</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentUsers as $u)
                                    <tr>
                                        <td class="fw-semibold">{{ $u->name }}</td>
                                        <td class="text-muted small">{{ $u->email }}</td>
                                        <td>
                                            <span class="badge bg-{{ $u->role === 'admin' ? 'danger' : ($u->role === 'employer' ? 'warning text-dark' : 'success') }}">
                                                {{ ucfirst($u->role) }}
                                            </span>
                                        </td>
                                        <td class="text-muted small">{{ $u->created_at->format('d M Y') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Recent Jobs --}}
                <div class="card border-0 shadow mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0"><i class="fa fa-briefcase me-2 text-success"></i>Recent Jobs</h5>
                            <a href="{{ route('admin.jobs') }}" class="btn btn-sm btn-outline-success">View All</a>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Job Title</th>
                                        <th>Company</th>
                                        <th>Type</th>
                                        <th>Status</th>
                                        <th>Posted</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentJobs as $job)
                                    <tr>
                                        <td class="fw-semibold">{{ $job->title }}</td>
                                        <td class="text-muted small">{{ $job->company->name ?? '—' }}</td>
                                        <td>
                                            <span class="badge bg-light text-dark border">
                                                {{ ucfirst(str_replace('-',' ', $job->job_type)) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $job->status === 'active' ? 'success' : 'secondary' }}">
                                                {{ ucfirst($job->status) }}
                                            </span>
                                            @if(!$job->is_approved)
                                                <span class="badge bg-warning text-dark ms-1">Pending</span>
                                            @endif
                                        </td>
                                        <td class="text-muted small">{{ $job->created_at->format('d M Y') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection
