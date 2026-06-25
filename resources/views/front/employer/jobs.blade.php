@extends('front.layouts.app')

@section('main')
<section class="section-5 bg-2">
    <div class="container py-5">
        <nav aria-label="breadcrumb" class="rounded-3 p-3 mb-4">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('employer.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">My Jobs</li>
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

                <div class="card border-0 shadow mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h4 class="mb-0"><i class="fa fa-briefcase me-2 text-primary"></i>My Job Listings</h4>
                                <small class="text-muted">{{ $jobs->total() }} job(s) posted</small>
                            </div>
                            <a href="{{ route('employer.jobs.create') }}" class="btn btn-primary">
                                <i class="fa fa-plus me-1"></i>Post New Job
                            </a>
                        </div>

                        @if($jobs->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Job Title</th>
                                        <th>Category</th>
                                        <th>Type</th>
                                        <th>Status</th>
                                        <th>Posted</th>
                                        <th>Deadline</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($jobs as $i => $job)
                                    <tr>
                                        <td class="text-muted small">{{ $jobs->firstItem() + $i }}</td>
                                        <td class="fw-semibold">{{ $job->title }}</td>
                                        <td>
                                            <span class="badge bg-info text-dark">
                                                {{ $job->category->name ?? '—' }}
                                            </span>
                                        </td>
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
                                        <td class="text-muted small">
                                            {{ $job->deadline ? \Carbon\Carbon::parse($job->deadline)->format('d M Y') : '—' }}
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <a href="{{ route('employer.jobs.edit', $job->id) }}"
                                                   class="btn btn-sm btn-outline-primary" title="Edit Job">
                                                    <i class="fa fa-pencil"></i>
                                                </a>
                                                <a href="{{ route('employer.applicants', $job->id) }}"
                                                   class="btn btn-sm btn-outline-success" title="View Applicants">
                                                    <i class="fa fa-users"></i>
                                                </a>
                                                <form action="{{ route('employer.jobs.destroy', $job->id) }}" method="POST"
                                                      onsubmit="return confirm('Are you sure you want to delete this job?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Job">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-center mt-3">
                            {{ $jobs->links('pagination::bootstrap-5') }}
                        </div>
                        @else
                            <div class="text-center py-5 text-muted">
                                <i class="fa fa-briefcase fa-3x mb-3 d-block"></i>
                                <h5>No jobs posted yet</h5>
                                <p>Start attracting top talent by posting your first job listing.</p>
                                <a href="{{ route('employer.jobs.create') }}" class="btn btn-primary mt-2">
                                    <i class="fa fa-plus me-1"></i>Post a Job
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection
