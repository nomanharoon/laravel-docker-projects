<!DOCTYPE html>
<html class="no-js" lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>CareerVibe | Find Best Jobs</title>
    <meta name="description" content="Find your dream job or hire top talent with CareerVibe." />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no, maximum-scale=1, user-scalable=no" />
    <meta name="HandheldFriendly" content="True" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css" />
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/style.css') }}" />
    <link rel="shortcut icon" type="image/png" href="{{ asset('assets/images/avatar7.png') }}" />
</head>
<body data-instant-intensity="mousedown">

<header class="site-header">
    <div class="topbar">
        <div class="container">
            <div class="topbar-inner">
                <div class="topbar-info">
                    <span><i class="fa fa-map-marker"></i> Islamabad, Pakistan</span>
                    <span class="d-none d-md-inline-flex"><i class="fa fa-phone"></i> +92 300 1234567</span>
                    <span class="d-none d-lg-inline-flex"><i class="fa fa-envelope"></i> info@jobportal.com</span>
                    <span class="d-none d-xl-inline-flex"><i class="fa fa-clock-o"></i> Mon-Fri: 9 AM - 6 PM</span>
                </div>
                <div class="topbar-social">
                    <a href="https://www.facebook.com" target="_blank" rel="noopener" aria-label="Facebook"><i class="fa fa-facebook"></i></a>
                    <a href="https://www.linkedin.com" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="fa fa-linkedin"></i></a>
                    <a href="https://x.com" target="_blank" rel="noopener" aria-label="Twitter"><i class="fa fa-twitter"></i></a>
                    <a href="https://www.instagram.com" target="_blank" rel="noopener" aria-label="Instagram"><i class="fa fa-instagram"></i></a>
                </div>
            </div>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-light main-navbar">
        <div class="container">
            <a class="navbar-brand brand-mark" href="{{ route('home') }}">
                <span class="brand-icon"><i class="fa fa-briefcase"></i></span>
                <span>
                    <span class="brand-name">CareerVibe</span>
                    <small>Job Portal</small>
                </span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
                    aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav main-menu ms-0 ms-lg-5 me-auto mb-3 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                           href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('front.jobs','jobs','job.show') ? 'active' : '' }}"
                           href="{{ route('front.jobs') }}">Jobs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('front.companies') ? 'active' : '' }}"
                           href="{{ route('front.companies') }}">Companies</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('front.candidates') ? 'active' : '' }}"
                           href="{{ route('front.candidates') }}">Candidates</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('front.about') ? 'active' : '' }}"
                           href="{{ route('front.about') }}">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('front.contact') ? 'active' : '' }}"
                           href="{{ route('front.contact') }}">Contact</a>
                    </li>
                </ul>

                @guest
                    <div class="nav-actions">
                        <a class="btn btn-login" href="{{ route('account.login') }}">Login</a>
                        <a class="btn btn-register" href="{{ route('account.registration') }}">Register</a>
                    </div>
                @else
                    @php $user = Auth::user(); @endphp
                    <div class="nav-actions">
                    <div class="dropdown">
                        <button class="btn btn-dashboard dropdown-toggle" type="button"
                                id="accountDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa fa-user-circle me-1"></i> {{ $user->name }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="accountDropdown">
                            @if($user->isAdmin())
                                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="fa fa-tachometer me-2"></i>Admin Dashboard</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.users') }}"><i class="fa fa-users me-2"></i>Manage Users</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.jobs') }}"><i class="fa fa-briefcase me-2"></i>Manage Jobs</a></li>
                            @elseif($user->isEmployer())
                                <li><a class="dropdown-item" href="{{ route('employer.dashboard') }}"><i class="fa fa-tachometer me-2"></i>Dashboard</a></li>
                                <li><a class="dropdown-item" href="{{ route('employer.jobs.create') }}"><i class="fa fa-plus me-2"></i>Post a Job</a></li>
                                <li><a class="dropdown-item" href="{{ route('employer.jobs') }}"><i class="fa fa-list me-2"></i>My Jobs</a></li>
                                <li><a class="dropdown-item" href="{{ route('employer.company') }}"><i class="fa fa-building me-2"></i>Company Profile</a></li>
                            @else
                                <li><a class="dropdown-item" href="{{ route('candidate.dashboard') }}"><i class="fa fa-tachometer me-2"></i>Dashboard</a></li>
                                <li><a class="dropdown-item" href="{{ route('candidate.applications') }}"><i class="fa fa-file-text me-2"></i>My Applications</a></li>
                                <li><a class="dropdown-item" href="{{ route('candidate.saved-jobs') }}"><i class="fa fa-heart me-2"></i>Saved Jobs</a></li>
                                <li><a class="dropdown-item" href="{{ route('candidate.profile') }}"><i class="fa fa-user me-2"></i>My Profile</a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="{{ route('account.logout') }}"><i class="fa fa-sign-out me-2"></i>Logout</a></li>
                        </ul>
                    </div>
                    @if($user->isEmployer())
                        <a class="btn btn-register" href="{{ route('employer.jobs.create') }}">Post a Job</a>
                    @endif
                    </div>
                @endguest
            </div>
        </div>
    </nav>
</header>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-0 rounded-0" role="alert" id="flash-success">
        <div class="container">{{ session('success') }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show mb-0 rounded-0" role="alert" id="flash-error">
        <div class="container">{{ session('error') }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@yield('main')

{{-- Profile picture change modal (shown only for logged-in users) --}}
@auth
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title pb-0" id="exampleModalLabel">Change Profile Picture</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="profilePicForm" name="profilePicForm" method="post">
                    <div class="mb-3">
                        <label for="image" class="form-label">Profile Image</label>
                        <input type="file" class="form-control" id="image" name="image">
                        <p></p>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary mx-3">Update</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endauth

<footer class="site-footer">
    <div class="footer-main">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <a class="footer-brand" href="{{ route('home') }}">
                        <span class="brand-icon"><i class="fa fa-briefcase"></i></span>
                        <span>CareerVibe</span>
                    </a>
                    <p class="footer-text">CareerVibe connects skilled professionals with trusted employers through a clean, focused, and reliable job search experience.</p>
                    <div class="footer-social">
                        <a href="https://www.facebook.com" target="_blank" rel="noopener" aria-label="Facebook"><i class="fa fa-facebook"></i></a>
                        <a href="https://www.linkedin.com" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="fa fa-linkedin"></i></a>
                        <a href="https://x.com" target="_blank" rel="noopener" aria-label="Twitter"><i class="fa fa-twitter"></i></a>
                        <a href="https://www.instagram.com" target="_blank" rel="noopener" aria-label="Instagram"><i class="fa fa-instagram"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h5>Quick Links</h5>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('front.jobs') }}">Jobs</a></li>
                        <li><a href="{{ route('front.companies') }}">Companies</a></li>
                        <li><a href="{{ route('front.about') }}">About</a></li>
                        <li><a href="{{ route('front.contact') }}">Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5>Contact Information</h5>
                    <ul class="footer-contact">
                        <li><i class="fa fa-map-marker"></i><span>Islamabad, Pakistan</span></li>
                        <li><i class="fa fa-phone"></i><span>+92 300 1234567</span></li>
                        <li><i class="fa fa-envelope"></i><span>info@jobportal.com</span></li>
                        <li><i class="fa fa-clock-o"></i><span>Mon-Fri: 9 AM - 6 PM</span></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h5>Candidate Links</h5>
                    <ul class="footer-links">
                        <li><a href="{{ route('front.jobs') }}">Browse Jobs</a></li>
                        <li><a href="{{ Auth::check() && Auth::user()->isCandidate() ? route('candidate.dashboard') : route('account.login') }}">Candidate Dashboard</a></li>
                        <li><a href="{{ Auth::check() && Auth::user()->isCandidate() ? route('candidate.applications') : route('account.login') }}">Applications</a></li>
                        <li><a href="{{ Auth::check() && Auth::user()->isCandidate() ? route('candidate.profile') : route('account.login') }}">Profile</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h5>Employer Links</h5>
                    <ul class="footer-links">
                        <li><a href="{{ Auth::check() && Auth::user()->isEmployer() ? route('employer.jobs.create') : route('account.login') }}">Post Jobs</a></li>
                        <li><a href="{{ Auth::check() && Auth::user()->isEmployer() ? route('employer.dashboard') : route('account.login') }}">Employer Dashboard</a></li>
                        <li><a href="{{ Auth::check() && Auth::user()->isEmployer() ? route('employer.jobs') : route('account.login') }}">Applications</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <div class="footer-bottom-inner">
                <p>&copy; {{ date('Y') }} CareerVibe. All Rights Reserved. Designed with &hearts;.</p>
                <div>
                    <a href="{{ route('front.privacy') }}">Privacy Policy</a>
                    <a href="{{ route('front.terms') }}">Terms &amp; Conditions</a>
                </div>
            </div>
        </div>
    </div>
    {{--
    <div class="container">
        <p class="text-center text-white pt-3 fw-bold fs-6">© {{ date('Y') }} CareerVibe &mdash; Find Your Dream Job</p>
    </div>
    --}}
</footer>

<script src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.bundle.5.1.3.min.js') }}"></script>
<script src="{{ asset('assets/js/instantpages.5.1.0.min.js') }}"></script>
<script src="{{ asset('assets/js/lazyload.17.6.0.min.js') }}"></script>
<script src="{{ asset('assets/js/custom.js') }}"></script>

<script>
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

// Auto-dismiss flash alerts
setTimeout(function() {
    $('#flash-success, #flash-error').fadeOut('slow');
}, 4000);

$(window).on('scroll', function() {
    $('.site-header').toggleClass('is-scrolled', $(this).scrollTop() > 8);
});
</script>

@auth
<script>
$("#profilePicForm").submit(function(e){
    e.preventDefault();
    var formData = new FormData(this);
    $.ajax({
        url: '{{ route("account.updateProfilePic") }}',
        type: 'post',
        data: formData,
        dataType: 'json',
        contentType: false,
        processData: false,
        success: function(response) {
            if (response.status == false) {
                var errors = response.errors;
                if (errors.image) {
                    $("#image").addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(errors.image);
                }
            } else {
                window.location.reload();
            }
        }
    });
});
</script>
@endauth

@yield('customJs')

</body>
</html>
