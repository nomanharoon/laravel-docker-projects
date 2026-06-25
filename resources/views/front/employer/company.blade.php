@extends('front.layouts.app')

@section('main')
<section class="section-5 bg-2">
    <div class="container py-5">
        <nav aria-label="breadcrumb" class="rounded-3 p-3 mb-4">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('employer.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Company Profile</li>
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
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <h4 class="mb-0"><i class="fa fa-building me-2 text-primary"></i>Company Profile</h4>
                            @if($company->logo ?? false)
                                <img src="{{ asset('company_logos/' . $company->logo) }}"
                                     alt="Company Logo" class="rounded shadow-sm" style="height:60px;object-fit:contain;">
                            @endif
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

                        <form action="{{ route('employer.company.save') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label fw-semibold">Company Name <span class="text-danger">*</span></label>
                                    <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
                                           value="{{ old('name', $company->name ?? '') }}" placeholder="Your company name">
                                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="website" class="form-label fw-semibold">Company Website</label>
                                    <input type="url" id="website" name="website" class="form-control @error('website') is-invalid @enderror"
                                           value="{{ old('website', $company->website ?? '') }}" placeholder="https://www.example.com">
                                    @error('website')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="location" class="form-label fw-semibold">Location / City</label>
                                <input type="text" id="location" name="location" class="form-control @error('location') is-invalid @enderror"
                                       value="{{ old('location', $company->location ?? '') }}" placeholder="e.g. New York, USA">
                                @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label fw-semibold">Company Description</label>
                                <textarea id="description" name="description" rows="5" class="form-control @error('description') is-invalid @enderror"
                                          placeholder="Tell candidates about your company, culture, and what makes you a great place to work...">{{ old('description', $company->description ?? '') }}</textarea>
                                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-4">
                                <label for="logo" class="form-label fw-semibold">Company Logo</label>
                                <input type="file" id="logo" name="logo" class="form-control @error('logo') is-invalid @enderror"
                                       accept="image/jpeg,image/png,image/jpg,image/gif">
                                <small class="text-muted">Accepted: JPG, PNG, GIF. Max: 2MB.
                                    @if($company->logo ?? false)
                                        Current logo is displayed above. Upload a new image to replace it.
                                    @endif
                                </small>
                                @error('logo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="fa fa-save me-2"></i>Save Company Profile
                                </button>
                                <a href="{{ route('employer.dashboard') }}" class="btn btn-outline-secondary px-4">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection
