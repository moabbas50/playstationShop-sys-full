@extends('admin.layouts.loglayout')
@section('content')
    <div class="pagetitle text-center">
        <h1>Video Creator Dashboard</h1>
        <h1 class="mt-5">confirm password</h1>
    </div><!-- End Page Title -->
    <!-- General Form Elements -->
    <div class="row d-flex mt-5 justify-content-center">
        <div class="col-lg-8">
            <form method="POST" action="{{ route('password.confirm') }}">
                @csrf
                <div class="row mb-3">
                    <label for="inputPassword" class="col-sm-2 col-form-label">Password</label>
                    <div class="col-sm-10">
                        <input type="password" type="password" name="password" required autocomplete="current-password"
                            class="form-control">
                    </div>
                </div>

                <div class="row mb-3 text-center">
                    <div class="col-sm-12">
                        <button type="submit" class="btn btn-primary">Confirm</button>
                    </div>
                </div>

            </form><!-- End General Form Elements -->
        </div>
    </div>
@endsection
