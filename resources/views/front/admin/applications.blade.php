@extends('front.layouts.app')

@section('main')
<section class="section-5 bg-2">
    <div class="container py-5">
        <nav aria-label="breadcrumb" class="rounded-3 p-3 mb-4">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">All Applications</li>
            </ol>
        </nav>
        <div class="row">
            <div class="col-lg-3">
                @include('front.layouts.leftbar')
            </div>
            <div class="col-lg-9">

                <div class="card border-0 shadow mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h4 class="mb-0"><i class="fa fa-file-text me-2 text-primary"></i>All Applications</h4>
                                <small class="text-muted">{{ $applications->total() }} application(s) found</small>
                            </div>
                        </div>

                        {{-- Status Filter --}}
                        <form action="{{ route('admin.applications') }}" method="GET" class="row g-2 mb-4">
                            <div class="col-md-4">
                                <select name="status" class="form-control form-select">
                                    <option value="">All Statuses</option>
                                    <option value="pending"     {{ request('status') == 'pending'     ? 'selected' : '' }}>Pending</option>
                                    <option value="shortlisted" {{ request('status') == 'shortlisted' ? 'selected' : '' }}>Shortlisted</option>
                                    <option value="hired"       {{ request('status') == 'hired'       ? 'selected' : '' }}>Hired</option>
                                    <option value="rejected"    {{ request('status') == 'rejected'    ? 'selected' : '' }}>Rejected</option>
                                </select>
                            </div>
                            <div class="col-md-4 d-flex gap-2">
                                <button type="submit" class="btn btn-primary flex-fill">Filter</button>
                                <a href="{{ route('admin.applications') }}" class="btn btn-outline-secondary flex-fill">Reset</a>
                            </div>
                        </form>

                        @if($applications->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Candidate</th>
                                        <th>Job Title</th>
                                        <th>Company</th>
                                        <th>Applied On</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($applications as $i => $app)
                                    <tr>
                                        <td class="text-muted small">{{ $applications->firstItem() + $i }}</td>
                                        <td>
                                            <strong>{{ $app->user->name ?? 'Deleted User' }}</strong>
                                            <br><small class="text-muted">{{ $app->user->email ?? '' }}</small>
                                        </td>
                                        <td>
                                            @if($app->job)
                                                <a href="{{ route('job.show', $app->job->id) }}" class="fw-semibold">
                                                    {{ $app->job->title }}
                                                </a>
                                            @else
                                                <span class="text-muted">Job removed</span>
                                            @endif
                                        </td>
                                        <td class="text-muted small">{{ optional($app->job?->company)->name ?? '—' }}</td>
                                        <td class="text-muted small">{{ $app->created_at->format('d M Y') }}</td>
                                        <td>
                                            @php
                                                $badgeMap = [
                                                    'pending'     => 'warning text-dark',
                                                    'shortlisted' => 'info text-dark',
                                                    'hired'       => 'success',
                                                    'rejected'    => 'danger',
                                                ];
                                                $badge = $badgeMap[$app->status] ?? 'secondary';
                                            @endphp
                                            <span class="badge bg-{{ $badge }}">{{ ucfirst($app->status) }}</span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-center mt-3">
                            {{ $applications->links('pagination::bootstrap-5') }}
                        </div>
                        @else
                            <div class="text-center py-5 text-muted">
                                <i class="fa fa-file-text fa-3x mb-3 d-block"></i>
                                <h5>No applications found</h5>
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection
