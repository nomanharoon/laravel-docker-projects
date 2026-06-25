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
                @if ($errors->has('email') || session('error'))
                    <p class="mb-3 alert alert-danger">
                        @if(session('error')) {{ session('error') }}
                        @elseif($errors->has('email')) {{ $errors->first('email') }}
                        @endif
                    </p>
                @endif

                <div class="card shadow border-0 p-5">
                    <h1 class="h3">Login</h1>
                    <form action="{{ route('account.authenticate') }}" method="post">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="mb-2">Email*</label>
                            <input type="text" value="{{ old('email') }}" name="email" id="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   placeholder="example@example.com">
                            @error('email')
                                <p class="invalid-feedback">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="password" class="mb-2">Password*</label>
                            <input type="password" name="password" id="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Enter Password">
                            @error('password')
                                <p class="invalid-feedback">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="justify-content-between d-flex">
                            <button class="btn btn-primary mt-2" id="btn-login">Login</button>
                            <a href="{{ route('account.forgotPassword') }}" class="mt-3">Forgot Password?</a>
                        </div>
                    </form>
                </div>

                <div class="mt-4 text-center">
                    <p>Do not have an account? <a href="{{ route('account.registration') }}">Register</a></p>
                </div>

            </div>
        </div>
        <div class="py-lg-5">&nbsp;</div>
    </div>
</section>
@endsection
