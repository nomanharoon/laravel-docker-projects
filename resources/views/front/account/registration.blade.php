@extends('front.layouts.app')

@section('main')
<section class="section-5">
    <div class="container my-5">
        <div class="py-lg-2">&nbsp;</div>
        <div class="row d-flex justify-content-center">
            <div class="col-md-6">
                <div class="card shadow border-0 p-5">
                    <h1 class="h3 mb-4">Create Account</h1>

                    <form method="POST" id="registrationForm" autocomplete="off">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="mb-2">Full Name*</label>
                            <input type="text" name="name" id="name" class="form-control"
                                   placeholder="Enter your name" autocomplete="off">
                            <p class="invalid-feedback-custom"></p>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="mb-2">Email Address*</label>
                            <input type="text" name="email" id="email" class="form-control"
                                   placeholder="Enter your email" autocomplete="off">
                            <p class="invalid-feedback-custom"></p>
                        </div>
                        <div class="mb-3">
                            <label for="role" class="mb-2">I am a*</label>
                            <select name="role" id="role" class="form-control form-select">
                                <option value="">-- Select Account Type --</option>
                                <option value="candidate">Candidate (Looking for Jobs)</option>
                                <option value="employer">Employer (Hiring)</option>
                            </select>
                            <p class="invalid-feedback-custom"></p>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="mb-2">Password*</label>
                            <input type="password" name="password" id="password" class="form-control"
                                   placeholder="Min 6 characters" autocomplete="new-password">
                            <p class="invalid-feedback-custom"></p>
                        </div>
                        <div class="mb-3">
                            <label for="confirm_password" class="mb-2">Confirm Password*</label>
                            <input type="password" name="confirm_password" id="confirm_password" class="form-control"
                                   placeholder="Repeat password" autocomplete="new-password">
                            <p class="invalid-feedback-custom"></p>
                        </div>
                        <button class="btn btn-primary mt-2 w-100" id="btn-register">Register</button>
                    </form>
                </div>
                <div class="mt-4 text-center">
                    <p>Already have an account? <a href="{{ route('account.login') }}">Login</a></p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('customJs')
<script>
$(document).ready(function(){
    $("#registrationForm").on('submit', function(e){
        e.preventDefault();

        // Reset errors
        $('input, select').removeClass('is-invalid');
        $('.invalid-feedback-custom').removeClass('text-danger').html('');

        $.ajax({
            url: "{{ route('account.processRegistration') }}",
            method: "POST",
            data: $('#registrationForm').serialize(),
            dataType: "json",
            success: function(response){
                if(response.status === "success"){
                    window.location.href = "{{ route('account.login') }}";
                }
            },
            error: function(xhr){
                if(xhr.status === 422){
                    var errors = xhr.responseJSON.errors;
                    $.each(errors, function(key, value){
                        var input = $('#' + key);
                        input.addClass('is-invalid');
                        input.closest('.mb-3').find('.invalid-feedback-custom')
                             .addClass('text-danger d-block')
                             .html(value[0]);
                    });
                }
            }
        });
    });
});
</script>
@endsection
