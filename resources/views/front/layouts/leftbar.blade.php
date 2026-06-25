@php $user = Auth::user(); @endphp

<div class="card border-0 shadow mb-4 p-3">
    <div class="s-body text-center mt-3">
        @if($user->image)
            <img src="{{ asset('profile_pics/' . $user->image) }}" alt="avatar" class="rounded-circle img-fluid" style="width:120px;height:120px;object-fit:cover;">
        @else
            <img src="{{ asset('assets/images/avatar7.png') }}" alt="avatar" class="rounded-circle img-fluid" style="width:120px;height:120px;object-fit:cover;">
        @endif
        <h5 class="mt-3 pb-0">{{ $user->name }}</h5>
        <p class="text-muted mb-1 fs-6">
            @if($user->isAdmin()) Administrator
            @elseif($user->isEmployer()) Employer
            @else {{ $user->designation ?? 'Candidate' }}
            @endif
        </p>
        <span class="badge bg-{{ $user->isAdmin() ? 'danger' : ($user->isEmployer() ? 'warning text-dark' : 'success') }} mb-2">
            {{ ucfirst($user->role) }}
        </span>
        <div class="d-flex justify-content-center mb-2">
            <button data-bs-toggle="modal" data-bs-target="#exampleModal" type="button" class="btn btn-sm btn-outline-primary">Change Photo</button>
        </div>
    </div>
</div>

<div class="card account-nav border-0 shadow mb-4 mb-lg-0">
    <div class="card-body p-0">
        <ul class="list-group list-group-flush">
            @if($user->isAdmin())
                <li class="list-group-item p-3 {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('admin.dashboard') }}"><i class="fa fa-tachometer me-2"></i>Dashboard</a>
                </li>
                <li class="list-group-item p-3 {{ request()->routeIs('admin.users') ? 'active' : '' }}">
                    <a href="{{ route('admin.users') }}"><i class="fa fa-users me-2"></i>Manage Users</a>
                </li>
                <li class="list-group-item p-3 {{ request()->routeIs('admin.jobs') ? 'active' : '' }}">
                    <a href="{{ route('admin.jobs') }}"><i class="fa fa-briefcase me-2"></i>Manage Jobs</a>
                </li>
                <li class="list-group-item p-3 {{ request()->routeIs('admin.companies') ? 'active' : '' }}">
                    <a href="{{ route('admin.companies') }}"><i class="fa fa-building me-2"></i>Manage Companies</a>
                </li>
                <li class="list-group-item p-3 {{ request()->routeIs('admin.applications') ? 'active' : '' }}">
                    <a href="{{ route('admin.applications') }}"><i class="fa fa-file-text me-2"></i>Applications</a>
                </li>
            @elseif($user->isEmployer())
                <li class="list-group-item p-3 {{ request()->routeIs('employer.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('employer.dashboard') }}"><i class="fa fa-tachometer me-2"></i>Dashboard</a>
                </li>
                <li class="list-group-item p-3 {{ request()->routeIs('employer.company') ? 'active' : '' }}">
                    <a href="{{ route('employer.company') }}"><i class="fa fa-building me-2"></i>Company Profile</a>
                </li>
                <li class="list-group-item p-3 {{ request()->routeIs('employer.jobs.create') ? 'active' : '' }}">
                    <a href="{{ route('employer.jobs.create') }}"><i class="fa fa-plus me-2"></i>Post a Job</a>
                </li>
                <li class="list-group-item p-3 {{ request()->routeIs('employer.jobs') ? 'active' : '' }}">
                    <a href="{{ route('employer.jobs') }}"><i class="fa fa-list me-2"></i>My Jobs</a>
                </li>
            @else
                <li class="list-group-item p-3 {{ request()->routeIs('candidate.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('candidate.dashboard') }}"><i class="fa fa-tachometer me-2"></i>Dashboard</a>
                </li>
                <li class="list-group-item p-3 {{ request()->routeIs('candidate.profile') ? 'active' : '' }}">
                    <a href="{{ route('candidate.profile') }}"><i class="fa fa-user me-2"></i>My Profile</a>
                </li>
                <li class="list-group-item p-3 {{ request()->routeIs('candidate.applications') ? 'active' : '' }}">
                    <a href="{{ route('candidate.applications') }}"><i class="fa fa-file-text me-2"></i>Applications</a>
                </li>
                <li class="list-group-item p-3 {{ request()->routeIs('candidate.saved-jobs') ? 'active' : '' }}">
                    <a href="{{ route('candidate.saved-jobs') }}"><i class="fa fa-heart me-2"></i>Saved Jobs</a>
                </li>
            @endif
            <li class="list-group-item p-3">
                <a href="{{ route('account.logout') }}" class="text-danger"><i class="fa fa-sign-out me-2"></i>Log Out</a>
            </li>
        </ul>
    </div>
</div>
