@extends('front.layouts.app')

@section('main')
<section class="section-5 bg-2">
    <div class="container py-5">
        <nav aria-label="breadcrumb" class="rounded-3 p-3 mb-4">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('employer.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('employer.jobs') }}">My Jobs</a></li>
                <li class="breadcrumb-item active">Applicants</li>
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

                {{-- Job Summary Card --}}
                <div class="card border-0 shadow mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h4 class="mb-1"><i class="fa fa-users me-2 text-primary"></i>Applicants</h4>
                                <p class="text-muted mb-0">
                                    <strong>{{ $job->title }}</strong>
                                    <span class="mx-2">|</span>
                                    <i class="fa fa-map-marker me-1"></i>{{ $job->location }}
                                    <span class="mx-2">|</span>
                                    <span class="badge bg-{{ $job->status === 'active' ? 'success' : 'secondary' }}">
                                        {{ ucfirst($job->status) }}
                                    </span>
                                </p>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-primary fs-6 px-3 py-2">{{ $applications->total() }} Applicant(s)</span>
                                <br>
                                <a href="{{ route('employer.jobs.edit', $job->id) }}" class="btn btn-outline-secondary btn-sm mt-2">
                                    <i class="fa fa-pencil me-1"></i>Edit Job
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Applicants Table --}}
                <div class="card border-0 shadow mb-4">
                    <div class="card-body p-4">
                        <h5 class="mb-4">Applications Received</h5>

                        @if($applications->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Candidate</th>
                                        <th>Email</th>
                                        <th>Applied On</th>
                                        <th>Status</th>
                                        <th>Resume</th>
                                        <th>Update Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($applications as $i => $app)
                                    <tr>
                                        <td class="text-muted small">{{ $applications->firstItem() + $i }}</td>
                                        <td>
                                            <strong>{{ $app->user->name }}</strong>
                                            @if($app->user->candidateProfile?->designation ?? $app->user->designation)
                                                <br><small class="text-muted">{{ $app->user->designation }}</small>
                                            @endif
                                        </td>
                                        <td class="small text-muted">{{ $app->user->email }}</td>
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
                                        <td>
                                            @if($app->user->candidateProfile?->resume)
                                                <a href="{{ asset('storage/' . $app->user->candidateProfile->resume) }}"
                                                   target="_blank" class="btn btn-xs btn-sm btn-outline-primary">
                                                    <i class="fa fa-file-pdf-o me-1"></i>View CV
                                                </a>
                                            @else
                                                <span class="text-muted small">—</span>
                                            @endif
                                        </td>
                                        <td>
                                            <form action="{{ route('employer.applicants.status', $app->id) }}" method="POST"
                                                  class="d-flex gap-1 align-items-center">
                                                @csrf
                                                <select name="status" class="form-select form-select-sm" style="min-width:110px;">
                                                    <option value="pending"     {{ $app->status == 'pending'     ? 'selected' : '' }}>Pending</option>
                                                    <option value="shortlisted" {{ $app->status == 'shortlisted' ? 'selected' : '' }}>Shortlisted</option>
                                                    <option value="hired"       {{ $app->status == 'hired'       ? 'selected' : '' }}>Hired</option>
                                                    <option value="rejected"    {{ $app->status == 'rejected'    ? 'selected' : '' }}>Rejected</option>
                                                </select>
                                                <button type="submit" class="btn btn-sm btn-primary" title="Update Status">
                                                    <i class="fa fa-check"></i>
                                                </button>
                                            </form>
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
                                <i class="fa fa-users fa-3x mb-3 d-block"></i>
                                <h5>No applications yet</h5>
                                <p>Share your job listing to attract candidates.</p>
                                <a href="{{ route('job.show', $job->id) }}" target="_blank" class="btn btn-outline-primary mt-2">
                                    <i class="fa fa-external-link me-1"></i>View Public Job Listing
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
