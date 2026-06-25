@extends('front.layouts.app')

@section('main')
<section class="section-5 bg-2">
    <div class="container py-5">
        <nav aria-label="breadcrumb" class="rounded-3 p-3 mb-4">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Manage Companies</li>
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
                                <h4 class="mb-0"><i class="fa fa-building me-2 text-primary"></i>Manage Companies</h4>
                                <small class="text-muted">{{ $companies->total() }} company(ies) found</small>
                            </div>
                        </div>

                        {{-- Search Filter --}}
                        <form action="{{ route('admin.companies') }}" method="GET" class="row g-2 mb-4">
                            <div class="col-md-8">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa fa-search"></i></span>
                                    <input type="text" name="search" class="form-control" placeholder="Search by company name..."
                                           value="{{ request('search') }}">
                                </div>
                            </div>
                            <div class="col-md-4 d-flex gap-2">
                                <button type="submit" class="btn btn-primary flex-fill">Search</button>
                                <a href="{{ route('admin.companies') }}" class="btn btn-outline-secondary flex-fill">Reset</a>
                            </div>
                        </form>

                        @if($companies->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Logo</th>
                                        <th>Company Name</th>
                                        <th>Owner</th>
                                        <th>Location</th>
                                        <th>Website</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($companies as $i => $company)
                                    <tr>
                                        <td class="text-muted small">{{ $companies->firstItem() + $i }}</td>
                                        <td>
                                            @if($company->logo)
                                                <img src="{{ asset('company_logos/' . $company->logo) }}"
                                                     alt="{{ $company->name }}" class="rounded"
                                                     style="width:40px;height:40px;object-fit:contain;">
                                            @else
                                                <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                                     style="width:40px;height:40px;">
                                                    <i class="fa fa-building text-muted"></i>
                                                </div>
                                            @endif
                                        </td>
                                        <td class="fw-semibold">{{ $company->name }}</td>
                                        <td class="text-muted small">{{ $company->user->name ?? '—' }}</td>
                                        <td class="text-muted small">{{ $company->location ?? '—' }}</td>
                                        <td>
                                            @if($company->website)
                                                <a href="{{ $company->website }}" target="_blank" class="small">
                                                    <i class="fa fa-external-link me-1"></i>Visit
                                                </a>
                                            @else
                                                <span class="text-muted small">—</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if(isset($company->is_approved) && $company->is_approved)
                                                <span class="badge bg-success"><i class="fa fa-check me-1"></i>Approved</span>
                                            @else
                                                <span class="badge bg-warning text-dark"><i class="fa fa-clock-o me-1"></i>Pending</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                @if(!isset($company->is_approved) || !$company->is_approved)
                                                <form action="{{ route('admin.companies.approve', $company->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-success" title="Approve Company">
                                                        <i class="fa fa-check"></i>
                                                    </button>
                                                </form>
                                                @endif
                                                <form action="{{ route('admin.companies.destroy', $company->id) }}" method="POST"
                                                      onsubmit="return confirm('Delete {{ addslashes($company->name) }}? This cannot be undone.')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Company">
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
                            {{ $companies->links('pagination::bootstrap-5') }}
                        </div>
                        @else
                            <div class="text-center py-5 text-muted">
                                <i class="fa fa-building fa-3x mb-3 d-block"></i>
                                <h5>No companies found</h5>
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection
