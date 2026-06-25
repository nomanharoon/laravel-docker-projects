@extends('front.layouts.app')

@section('main')
<section class="section-5 bg-2">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="card border-0 shadow p-4 p-md-5">
                    <h2 class="mb-3">Candidates</h2>
                    <p class="text-muted mb-4">Create a profile, upload your resume, save roles, and track every application from one simple dashboard.</p>
                    <a href="{{ route('account.registration') }}" class="btn btn-primary">Create Candidate Account</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
