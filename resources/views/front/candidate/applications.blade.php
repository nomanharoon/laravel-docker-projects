@extends('front.layouts.app')

@section('main')
<section class="section-5 bg-2">
    <div class="container py-5">
        <nav aria-label="breadcrumb" class="rounded-3 p-3 mb-4">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active">My Applications</li>
            </ol>
        </nav>
        <div class="row">
            <div class="col-lg-3">
                @include('front.layouts.leftbar')
            </div>
            <div class="col-lg-9">
                <div class="card border-0 shadow mb-4">
                    <div class="card-body p-4">
                        <h4 class="mb-4">My Job Applications</h4>
                        @if($applications->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Job Title</th>
                                        <th>Company</th>
                                        <th>Type</th>
                                        <th>Applied On</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($applications as $i => $app)
                                    <tr>
                                        <td>{{ $applications->firstItem() + $i }}</td>
                                        <td>
                                            @if($app->job)
                                                <a href="{{ route('job.show', $app->job->id) }}">{{ $app->job->title }}</a>
                                            @else
                                                <span class="text-muted">Job removed</span>
                                            @endif
                                        </td>
                                        <td>{{ optional($app->job->company)->name ?? 'N/A' }}</td>
                                        <td>
                                            @if($app->job)
                                                <span class="badge bg-light text-dark border">
                                                    {{ ucfirst(str_replace('-',' ',$app->job->job_type)) }}
                                                </span>
                                            @endif
                                        </td>
                                        <td>{{ $app->created_at->format('d M Y') }}</td>
                                        <td>
                                            @php
                                                $badges = ['pending'=>'warning text-dark','shortlisted'=>'info text-dark','hired'=>'success','rejected'=>'danger'];
                                                $badge = $badges[$app->status] ?? 'secondary';
                                            @endphp
                                            <span class="badge bg-{{ $badge }}">{{ ucfirst($app->status) }}</span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="pagination-wrap mt-3">
                            {{ $applications->links('pagination::bootstrap-5') }}
                        </div>
                        @else
                            <div class="text-center py-5 text-muted">
                                <i class="fa fa-file-text fa-3x mb-3 d-block"></i>
                                <h5>No applications yet</h5>
                                <a href="{{ route('front.jobs') }}" class="btn btn-primary mt-2">Browse Jobs</a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
