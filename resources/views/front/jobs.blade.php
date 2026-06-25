@extends('front.layouts.app')

@section('main')
<section class="section-3 py-5 bg-2">
    <div class="container">
        <div class="row">
            <div class="col-6 col-md-10">
                <h2>Find Jobs</h2>
                <p class="text-muted">{{ $jobs->total() }} job(s) found</p>
            </div>
            <div class="col-6 col-md-2">
                <form method="GET" action="{{ route('front.jobs') }}" id="sortForm">
                    @foreach(request()->except('sort') as $key => $val)
                        <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                    @endforeach
                    <select name="sort" id="sort" class="form-control" onchange="document.getElementById('sortForm').submit()">
                        <option value="latest" {{ request('sort','latest')=='latest' ? 'selected' : '' }}>Latest</option>
                        <option value="oldest" {{ request('sort')=='oldest' ? 'selected' : '' }}>Oldest</option>
                    </select>
                </form>
            </div>
        </div>

        <div class="row pt-5">
            {{-- Sidebar filters --}}
            <div class="col-md-4 col-lg-3 sidebar mb-4">
                <form method="GET" action="{{ route('front.jobs') }}" id="filterForm">
                    <div class="card border-0 shadow p-4">
                        <div class="mb-4">
                            <h2 class="fs-5">Keywords</h2>
                            <input type="text" name="keyword" value="{{ request('keyword') }}"
                                   placeholder="Job title, skills..." class="form-control">
                        </div>
                        <div class="mb-4">
                            <h2 class="fs-5">Location</h2>
                            <input type="text" name="location" value="{{ request('location') }}"
                                   placeholder="City, country..." class="form-control">
                        </div>
                        <div class="mb-4">
                            <h2 class="fs-5">Category</h2>
                            <select name="category" class="form-control form-select">
                                <option value="">All Categories</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <h2 class="fs-5">Job Type</h2>
                            @foreach(['full-time'=>'Full Time','part-time'=>'Part Time','freelance'=>'Freelance','remote'=>'Remote'] as $val => $label)
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="job_type" value="{{ $val }}" id="type_{{ $val }}"
                                       {{ request('job_type') == $val ? 'checked' : '' }}>
                                <label class="form-check-label" for="type_{{ $val }}">{{ $label }}</label>
                            </div>
                            @endforeach
                            @if(request('job_type'))
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="job_type" value="" id="type_all" checked>
                                <label class="form-check-label text-muted" for="type_all">All Types</label>
                            </div>
                            @endif
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Search Jobs</button>
                        <a href="{{ route('front.jobs') }}" class="btn btn-outline-secondary mt-2 w-100">Clear Filters</a>
                    </div>
                </form>
            </div>

            {{-- Job listings --}}
            <div class="col-md-8 col-lg-9">
                @if($jobs->count() > 0)
                <div class="row">
                    @foreach($jobs as $job)
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card border-0 p-3 shadow h-100">
                            <div class="card-body d-flex flex-column">
                                @if($job->company && $job->company->logo)
                                    <img src="{{ asset('company_logos/' . $job->company->logo) }}"
                                         alt="{{ $job->company->name }}" class="mb-2 rounded" style="width:48px;height:48px;object-fit:contain;">
                                @endif
                                <h3 class="border-0 fs-5 pb-1 mb-0">{{ $job->title }}</h3>
                                <p class="text-muted small mb-1">{{ $job->company->name ?? 'N/A' }}</p>
                                <p class="text-muted small mb-2">{{ Str::limit($job->description, 80) }}</p>
                                <div class="bg-light p-2 border rounded mb-2">
                                    <p class="mb-1 small"><i class="fa fa-map-marker me-1 text-primary"></i> {{ $job->location }}</p>
                                    <p class="mb-1 small">
                                        <i class="fa fa-clock-o me-1 text-primary"></i>
                                        {{ ucfirst(str_replace('-',' ',$job->job_type)) }}
                                    </p>
                                    @if($job->salary_min || $job->salary_max)
                                    <p class="mb-0 small">
                                        <i class="fa fa-usd me-1 text-primary"></i>
                                        {{ $job->salary_min ? number_format($job->salary_min) : '' }}
                                        {{ ($job->salary_min && $job->salary_max) ? ' – ' : '' }}
                                        {{ $job->salary_max ? number_format($job->salary_max) : '' }}
                                    </p>
                                    @endif
                                </div>
                                <span class="badge bg-info text-dark mb-2">{{ $job->category->name ?? '' }}</span>
                                <div class="mt-auto">
                                    <a href="{{ route('job.show', $job->id) }}" class="btn btn-primary btn-sm w-100">View Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="pagination-wrap mt-4">
                    {{ $jobs->links('pagination::bootstrap-5') }}
                </div>
                @else
                    <div class="text-center py-5">
                        <i class="fa fa-search fa-3x text-muted mb-3"></i>
                        <h4 class="text-muted">No jobs found matching your criteria.</h4>
                        <a href="{{ route('front.jobs') }}" class="btn btn-outline-primary mt-2">Clear Filters</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
