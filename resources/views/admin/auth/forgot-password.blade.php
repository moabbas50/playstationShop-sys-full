@extends('admin.layouts.loglayout')
@section('content')
    <div class="pagetitle text-center mt-5">
        <h1>Playstation</h1>
        <h1 class="mt-5">forget password</h1>
    </div><!-- End Page Title -->
    <!-- General Form Elements -->
    <div class="row d-flex mt-5 justify-content-center">
        <div class="col-lg-8">
            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="row mb-3">
                    <label for="inputEmail" class="col-sm-2 col-form-label">Email</label>
                    <div class="col-sm-10">
                        <input type="email" class="form-control" :value="old('email')" required autofocus>
                    </div>
                </div>


                <div class="row mb-3 text-center">
                    <div class="col-sm-12">
                        <button type="submit" class="btn btn-primary">Email Password Reset Link</button>
                    </div>
                </div>

            </form><!-- End General Form Elements -->
        </div>
    </div>
@endsection
