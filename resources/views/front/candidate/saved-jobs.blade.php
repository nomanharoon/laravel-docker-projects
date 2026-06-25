@extends('front.layouts.app')

@section('main')
<section class="section-5 bg-2">
    <div class="container py-5">
        <nav aria-label="breadcrumb" class="rounded-3 p-3 mb-4">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active">Saved Jobs</li>
            </ol>
        </nav>
        <div class="row">
            <div class="col-lg-3">
                @include('front.layouts.leftbar')
            </div>
            <div class="col-lg-9">
                <div class="card border-0 shadow mb-4">
                    <div class="card-body p-4">
                        <h4 class="mb-4">Saved Jobs</h4>
                        @if($savedJobs->count() > 0)
                        <div class="row">
                            @foreach($savedJobs as $saved)
                            @if($saved->job)
                            <div class="col-md-6 mb-4">
                                <div class="card border h-100">
                                    <div class="card-body">
                                        <h5 class="card-title">
                                            <a href="{{ route('job.show', $saved->job->id) }}">{{ $saved->job->title }}</a>
                                        </h5>
                                        <p class="text-muted mb-1 small">{{ optional($saved->job->company)->name }}</p>
                                        <p class="mb-1 small"><i class="fa fa-map-marker text-primary me-1"></i> {{ $saved->job->location }}</p>
                                        <p class="mb-2 small">
                                            <span class="badge bg-light text-dark border">{{ ucfirst(str_replace('-',' ',$saved->job->job_type)) }}</span>
                                            <span class="badge bg-info text-dark">{{ optional($saved->job->category)->name }}</span>
                                        </p>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('job.show', $saved->job->id) }}" class="btn btn-sm btn-primary">View Job</a>
                                            <form action="{{ route('candidate.job.unsave', $saved->job->id) }}" method="POST">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger">
                                                    <i class="fa fa-trash"></i> Remove
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                            @endforeach
                        </div>
                        <div class="d-flex justify-content-center">
                            {{ $savedJobs->links('pagination::bootstrap-5') }}
                        </div>
                        @else
                            <div class="text-center py-5 text-muted">
                                <i class="fa fa-heart fa-3x mb-3 d-block"></i>
                                <h5>No saved jobs yet</h5>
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
