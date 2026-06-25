@extends('front.layouts.app')

@section('main')
<section class="section-5 bg-2">
    <div class="container py-5">
        <nav aria-label="breadcrumb" class="rounded-3 p-3 mb-4">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Manage Users</li>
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
                                <h4 class="mb-0"><i class="fa fa-users me-2 text-primary"></i>Manage Users</h4>
                                <small class="text-muted">{{ $users->total() }} user(s) found</small>
                            </div>
                        </div>

                        {{-- Filters --}}
                        <form action="{{ route('admin.users') }}" method="GET" class="row g-2 mb-4">
                            <div class="col-md-6">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa fa-search"></i></span>
                                    <input type="text" name="search" class="form-control" placeholder="Search by name or email..."
                                           value="{{ request('search') }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <select name="role" class="form-control form-select">
                                    <option value="">All Roles</option>
                                    <option value="admin"     {{ request('role') == 'admin'     ? 'selected' : '' }}>Admin</option>
                                    <option value="employer"  {{ request('role') == 'employer'  ? 'selected' : '' }}>Employer</option>
                                    <option value="candidate" {{ request('role') == 'candidate' ? 'selected' : '' }}>Candidate</option>
                                </select>
                            </div>
                            <div class="col-md-3 d-flex gap-2">
                                <button type="submit" class="btn btn-primary flex-fill">Filter</button>
                                <a href="{{ route('admin.users') }}" class="btn btn-outline-secondary flex-fill">Reset</a>
                            </div>
                        </form>

                        @if($users->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Joined</th>
                                        <th>Change Role</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($users as $i => $u)
                                    <tr>
                                        <td class="text-muted small">{{ $users->firstItem() + $i }}</td>
                                        <td class="fw-semibold">{{ $u->name }}</td>
                                        <td class="text-muted small">{{ $u->email }}</td>
                                        <td>
                                            <span class="badge bg-{{ $u->role === 'admin' ? 'danger' : ($u->role === 'employer' ? 'warning text-dark' : 'success') }}">
                                                {{ ucfirst($u->role) }}
                                            </span>
                                        </td>
                                        <td class="text-muted small">{{ $u->created_at->format('d M Y') }}</td>
                                        <td>
                                            @if(!$u->isAdmin())
                                            <form action="{{ route('admin.users.role', $u->id) }}" method="POST"
                                                  class="d-flex gap-1 align-items-center">
                                                @csrf
                                                <select name="role" class="form-select form-select-sm" style="min-width:100px;">
                                                    <option value="candidate" {{ $u->role == 'candidate' ? 'selected' : '' }}>Candidate</option>
                                                    <option value="employer"  {{ $u->role == 'employer'  ? 'selected' : '' }}>Employer</option>
                                                    <option value="admin"     {{ $u->role == 'admin'     ? 'selected' : '' }}>Admin</option>
                                                </select>
                                                <button type="submit" class="btn btn-sm btn-outline-primary" title="Update Role">
                                                    <i class="fa fa-check"></i>
                                                </button>
                                            </form>
                                            @else
                                                <span class="text-muted small">Protected</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if(!$u->isAdmin())
                                            <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST"
                                                  onsubmit="return confirm('Delete user {{ addslashes($u->name) }}? This cannot be undone.')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete User">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-center mt-3">
                            {{ $users->links('pagination::bootstrap-5') }}
                        </div>
                        @else
                            <div class="text-center py-5 text-muted">
                                <i class="fa fa-users fa-3x mb-3 d-block"></i>
                                <h5>No users found</h5>
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection
