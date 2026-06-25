@extends('front.layouts.app')

@section('main')
<section class="section-5">
    <div class="container my-5">
        <div class="py-lg-2">&nbsp;</div>
        <div class="row d-flex justify-content-center">
            <div class="col-md-5">

                @if (session('success'))
                    <p class="mb-3 alert alert-success">{{ session('success') }}</p>
                @endif

                @if ($errors->any())
                    <p class="mb-3 alert alert-danger">{{ $errors->first() }}</p>
                @endif

                <div class="card shadow border-0 p-5">
                    <h1 class="h3">Forgot Password</h1>
                    <p class="text-muted mb-4">Enter your registered email address and we'll send you a link to reset your password.</p>

                    <form action="{{ route('account.sendResetLink') }}" method="post">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="mb-2">Email Address*</label>
                            <input type="email" value="{{ old('email') }}" name="email" id="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   placeholder="example@example.com">
                            @error('email')
                                <p class="invalid-feedback">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="d-grid">
                            <button class="btn btn-primary mt-2" type="submit">Send Reset Link</button>
                        </div>
                    </form>
                </div>

                <div class="mt-4 text-center">
                    <p>Remembered your password? <a href="{{ route('account.login') }}">Login</a></p>
                </div>

            </div>
        </div>
        <div class="py-lg-5">&nbsp;</div>
    </div>
</section>
@endsection
