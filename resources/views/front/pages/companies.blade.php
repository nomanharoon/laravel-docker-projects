@extends('front.layouts.app')

@section('main')
<section class="section-5 bg-2">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="card border-0 shadow p-4 p-md-5">
                    <h2 class="mb-3">Companies</h2>
                    <p class="text-muted mb-4">Explore employers hiring through CareerVibe and find teams that match your skills, goals, and preferred work style.</p>
                    <a href="{{ route('front.jobs') }}" class="btn btn-primary">Browse Active Jobs</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
