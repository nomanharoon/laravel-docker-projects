@extends('front.layouts.app')

@section('main')
<section class="section-5 bg-2">
    <div class="container py-5">
        <nav aria-label="breadcrumb" class="rounded-3 p-3 mb-4">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('employer.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('employer.jobs') }}">My Jobs</a></li>
                <li class="breadcrumb-item active">Edit Job</li>
            </ol>
        </nav>
        <div class="row">
            <div class="col-lg-3">
                @include('front.layouts.leftbar')
            </div>
            <div class="col-lg-9">

                <div class="card border-0 shadow mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <h4 class="mb-0"><i class="fa fa-pencil me-2 text-primary"></i>Edit Job: {{ $job->title }}</h4>
                            <a href="{{ route('employer.applicants', $job->id) }}" class="btn btn-outline-success btn-sm">
                                <i class="fa fa-users me-1"></i>View Applicants
                            </a>
                        </div>

                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('employer.jobs.update', $job->id) }}" method="POST">
                            @csrf @method('PUT')

                            {{-- Basic Info --}}
                            <h6 class="text-uppercase text-muted fw-bold mb-3 border-bottom pb-2">Basic Information</h6>
                            <div class="row">
                                <div class="col-md-8 mb-3">
                                    <label for="title" class="form-label fw-semibold">Job Title <span class="text-danger">*</span></label>
                                    <input type="text" id="title" name="title" class="form-control @error('title') is-invalid @enderror"
                                           value="{{ old('title', $job->title) }}" placeholder="e.g. Senior PHP Developer">
                                    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="category_id" class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
                                    <select id="category_id" name="category_id" class="form-control form-select @error('category_id') is-invalid @enderror">
                                        <option value="">Select Category</option>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}" {{ old('category_id', $job->category_id) == $cat->id ? 'selected' : '' }}>
                                                {{ $cat->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="location" class="form-label fw-semibold">Location <span class="text-danger">*</span></label>
                                    <input type="text" id="location" name="location" class="form-control @error('location') is-invalid @enderror"
                                           value="{{ old('location', $job->location) }}" placeholder="e.g. New York, Remote">
                                    @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="job_type" class="form-label fw-semibold">Job Type <span class="text-danger">*</span></label>
                                    <select id="job_type" name="job_type" class="form-control form-select @error('job_type') is-invalid @enderror">
                                        <option value="full-time"  {{ old('job_type', $job->job_type) == 'full-time'  ? 'selected' : '' }}>Full Time</option>
                                        <option value="part-time"  {{ old('job_type', $job->job_type) == 'part-time'  ? 'selected' : '' }}>Part Time</option>
                                        <option value="freelance"  {{ old('job_type', $job->job_type) == 'freelance'  ? 'selected' : '' }}>Freelance</option>
                                        <option value="remote"     {{ old('job_type', $job->job_type) == 'remote'     ? 'selected' : '' }}>Remote</option>
                                    </select>
                                    @error('job_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="status" class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                                    <select id="status" name="status" class="form-control form-select @error('status') is-invalid @enderror">
                                        <option value="active"   {{ old('status', $job->status) == 'active'   ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ old('status', $job->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            {{-- Description --}}
                            <h6 class="text-uppercase text-muted fw-bold mb-3 border-bottom pb-2 mt-2">Job Details</h6>
                            <div class="mb-3">
                                <label for="description" class="form-label fw-semibold">Job Description <span class="text-danger">*</span></label>
                                <textarea id="description" name="description" rows="6" class="form-control @error('description') is-invalid @enderror"
                                          placeholder="Describe the role and responsibilities...">{{ old('description', $job->description) }}</textarea>
                                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-3">
                                <label for="requirements" class="form-label fw-semibold">Requirements</label>
                                <textarea id="requirements" name="requirements" rows="4" class="form-control @error('requirements') is-invalid @enderror"
                                          placeholder="List required skills and qualifications...">{{ old('requirements', $job->requirements) }}</textarea>
                                @error('requirements')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            {{-- Salary & Details --}}
                            <h6 class="text-uppercase text-muted fw-bold mb-3 border-bottom pb-2 mt-2">Compensation & Details</h6>
                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <label for="salary_min" class="form-label fw-semibold">Min Salary ($)</label>
                                    <input type="number" id="salary_min" name="salary_min" class="form-control @error('salary_min') is-invalid @enderror"
                                           value="{{ old('salary_min', $job->salary_min) }}" min="0">
                                    @error('salary_min')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="salary_max" class="form-label fw-semibold">Max Salary ($)</label>
                                    <input type="number" id="salary_max" name="salary_max" class="form-control @error('salary_max') is-invalid @enderror"
                                           value="{{ old('salary_max', $job->salary_max) }}" min="0">
                                    @error('salary_max')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="experience" class="form-label fw-semibold">Experience</label>
                                    <input type="text" id="experience" name="experience" class="form-control @error('experience') is-invalid @enderror"
                                           value="{{ old('experience', $job->experience) }}" placeholder="e.g. 2-3 years">
                                    @error('experience')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="vacancies" class="form-label fw-semibold">Vacancies</label>
                                    <input type="number" id="vacancies" name="vacancies" class="form-control @error('vacancies') is-invalid @enderror"
                                           value="{{ old('vacancies', $job->vacancies) }}" min="1">
                                    @error('vacancies')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="deadline" class="form-label fw-semibold">Application Deadline</label>
                                    <input type="date" id="deadline" name="deadline" class="form-control @error('deadline') is-invalid @enderror"
                                           value="{{ old('deadline', $job->deadline ? \Carbon\Carbon::parse($job->deadline)->format('Y-m-d') : '') }}">
                                    @error('deadline')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="d-flex gap-2 mt-2">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="fa fa-save me-2"></i>Update Job
                                </button>
                                <a href="{{ route('employer.jobs') }}" class="btn btn-outline-secondary px-4">Cancel</a>
                                <form action="{{ route('employer.jobs.destroy', $job->id) }}" method="POST" class="ms-auto"
                                      onsubmit="return confirm('Are you sure you want to delete this job permanently?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger px-4">
                                        <i class="fa fa-trash me-2"></i>Delete Job
                                    </button>
                                </form>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection
