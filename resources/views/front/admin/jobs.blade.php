@extends('front.layouts.app')

@section('main')
<section class="section-5 bg-2">
    <div class="container py-5">
        <nav aria-label="breadcrumb" class="rounded-3 p-3 mb-4">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Manage Jobs</li>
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

                <div class="card border-0 shadow mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h4 class="mb-0"><i class="fa fa-briefcase me-2 text-primary"></i>Manage Jobs</h4>
                                <small class="text-muted">{{ $jobs->total() }} job(s) found</small>
                            </div>
                        </div>

                        {{-- Filters --}}
                        <form action="{{ route('admin.jobs') }}" method="GET" class="row g-2 mb-4">
                            <div class="col-md-6">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa fa-search"></i></span>
                                    <input type="text" name="search" class="form-control" placeholder="Search by title..."
                                           value="{{ request('search') }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <select name="status" class="form-control form-select">
                                    <option value="">All Statuses</option>
                                    <option value="active"   {{ request('status') == 'active'   ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                            <div class="col-md-3 d-flex gap-2">
                                <button type="submit" class="btn btn-primary flex-fill">Filter</button>
                                <a href="{{ route('admin.jobs') }}" class="btn btn-outline-secondary flex-fill">Reset</a>
                            </div>
                        </form>

                        @if($jobs->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Job Title</th>
                                        <th>Company</th>
                                        <th>Type</th>
                                        <th>Status</th>
                                        <th>Approval</th>
                                        <th>Posted</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($jobs as $i => $job)
                                    <tr>
                                        <td class="text-muted small">{{ $jobs->firstItem() + $i }}</td>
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
                                        </td>
                                        <td>
                                            @if($job->is_approved)
                                                <span class="badge bg-success"><i class="fa fa-check me-1"></i>Approved</span>
                                            @else
                                                <span class="badge bg-warning text-dark"><i class="fa fa-clock-o me-1"></i>Pending</span>
                                            @endif
                                        </td>
                                        <td class="text-muted small">{{ $job->created_at->format('d M Y') }}</td>
                                        <td>
                                            <div class="d-flex gap-1 flex-wrap">
                                                @if(!$job->is_approved)
                                                <form action="{{ route('admin.jobs.approve', $job->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="btn btn-xs btn-sm btn-outline-success" title="Approve">
                                                        <i class="fa fa-check"></i>
                                                    </button>
                                                </form>
                                                @else
                                                <form action="{{ route('admin.jobs.reject', $job->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="btn btn-xs btn-sm btn-outline-warning" title="Reject">
                                                        <i class="fa fa-times"></i>
                                                    </button>
                                                </form>
                                                @endif
                                                <form action="{{ route('admin.jobs.destroy', $job->id) }}" method="POST"
                                                      onsubmit="return confirm('Delete this job permanently?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-xs btn-sm btn-outline-danger" title="Delete">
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
                                <h5>No jobs found</h5>
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection
