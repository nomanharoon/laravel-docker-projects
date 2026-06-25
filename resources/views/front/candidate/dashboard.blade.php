@extends('front.layouts.app')

@section('main')
<section class="section-5 bg-2">
    <div class="container py-5">
        <nav aria-label="breadcrumb" class="rounded-3 p-3 mb-4">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active">Candidate Dashboard</li>
            </ol>
        </nav>
        <div class="row">
            <div class="col-lg-3">
                @include('front.layouts.leftbar')
            </div>
            <div class="col-lg-9">

                {{-- Stats --}}
                <div class="row mb-4">
                    <div class="col-sm-6 mb-3">
                        <div class="card border-0 shadow text-center p-4">
                            <i class="fa fa-file-text fa-2x text-primary mb-2"></i>
                            <h2 class="mb-0">{{ $totalApplications }}</h2>
                            <p class="text-muted mb-0">Total Applications</p>
                        </div>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <div class="card border-0 shadow text-center p-4">
                            <i class="fa fa-heart fa-2x text-danger mb-2"></i>
                            <h2 class="mb-0">{{ $savedJobs }}</h2>
                            <p class="text-muted mb-0">Saved Jobs</p>
                        </div>
                    </div>
                </div>

                {{-- Quick actions --}}
                <div class="card border-0 shadow mb-4">
                    <div class="card-body p-4">
                        <h5 class="mb-3">Quick Actions</h5>
                        <a href="{{ route('front.jobs') }}" class="btn btn-primary me-2 mb-2">
                            <i class="fa fa-search me-1"></i> Browse Jobs
                        </a>
                        <a href="{{ route('candidate.profile') }}" class="btn btn-outline-primary me-2 mb-2">
                            <i class="fa fa-user me-1"></i> Update Profile
                        </a>
                        <a href="{{ route('candidate.applications') }}" class="btn btn-outline-secondary mb-2">
                            <i class="fa fa-list me-1"></i> My Applications
                        </a>
                    </div>
                </div>

                {{-- Recent applications --}}
                <div class="card border-0 shadow mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">Recent Applications</h5>
                            <a href="{{ route('candidate.applications') }}" class="btn btn-sm btn-outline-primary">View All</a>
                        </div>
                        @if($recentApplications->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Job</th>
                                        <th>Company</th>
                                        <th>Applied</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentApplications as $app)
                                    <tr>
                                        <td>
                                            <a href="{{ route('job.show', $app->job->id) }}">{{ $app->job->title }}</a>
                                        </td>
                                        <td>{{ $app->job->company->name ?? 'N/A' }}</td>
                                        <td>{{ $app->created_at->format('d M Y') }}</td>
                                        <td>
                                            @php
                                                $badges = ['pending'=>'warning','shortlisted'=>'info','hired'=>'success','rejected'=>'danger'];
                                                $badge = $badges[$app->status] ?? 'secondary';
                                            @endphp
                                            <span class="badge bg-{{ $badge }} {{ in_array($app->status,['pending','shortlisted']) ? 'text-dark':'' }}">
                                                {{ ucfirst($app->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @else
                            <div class="text-center py-4 text-muted">
                                <i class="fa fa-file-text fa-2x mb-2 d-block"></i>
                                No applications yet. <a href="{{ route('front.jobs') }}">Browse jobs</a> to get started.
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection
