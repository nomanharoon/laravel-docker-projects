{{-- ISSUE FIX: Changed @extends('front.layouts.leftbar') to @extends('front.layouts.app').
     The parent layout should be app.blade.php, not leftbar.blade.php (which is a partial, not a layout). --}}
@extends('front.layouts.app')

@section('main')
    <div class="container">
        <div class="row">
            <div class="col-lg-3">
                {{-- Leftbar will be yielded from the parent layout --}}
                @yield('leftbar')
            </div>
            <div class="col-lg-9">
                <h1>Sections Page</h1>
                <!-- Add your main content here -->
            </div>
        </div>
    </div>
@endsection

