@extends('admin.layouts.loglayout')
@section('content')
    <section id="hero" class="hero d-flex flex-column justify-content-center align-items-center" data-aos="fade"
        data-aos-delay="1000">
        <div class="pagetitle text-center">
            <h1>Playstation</h1>

            <img width="250" src="{{ url('admin/assets/img//card.jpg') }}" alt="">
            <h1 class="mt-5">Login</h1>
            @if ($errors->any())
                @foreach ($errors->all() as $error)
                    <li class="text-danger">{{ $error }}</li>
                @endforeach
            @endif
            @if (Session::has('status'))
                    <div class="alert alert-danger">
                        {{ Session::get('error') }}
                    </div>
                @endif
        </div><!-- End Page Title -->
        <!-- General Form Elements -->
        <div class="row d-flex mt-5 justify-content-center">
            <div class="col-lg-8">
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('patch')
                    <div class="row mb-3">
                        <label for="inputEmail" class="col-sm-2 col-form-label">User Name</label>
                        <div class="col-sm-10">
                            <input type="text" name="name" class="form-control" :value="old('name', $user->name)">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="inputEmail" class="col-sm-2 col-form-label">Email</label>
                        <div class="col-sm-10">
                            <input type="text" name="email" class="form-control" :value="old('email', $user->email)">
                        </div>
                    </div>
                    
                    <div class="row mb-3 text-center">
                        <div class="col-sm-12">
                            <button type="submit" class="btn btn-warning">update</button>
                        </div>
                    </div>

                </form><!-- End General Form Elements -->
            </div>
        </div>
        <div class="row d-flex mt-5 justify-content-center">
            <div class="col-lg-8">
                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    @method('put')
            
                    <div class="row mb-3">
                        <label for="inputPassword" class="col-sm-2 col-form-label">Current Password</label>
                        <div class="col-sm-10">
                            <input type="password" name="current_password" class="form-control">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="inputPassword" class="col-sm-2 col-form-label">New Password</label>
                        <div class="col-sm-10">
                            <input type="password" name="password" class="form-control">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="inputPassword" class="col-sm-2 col-form-label">Confirm Password</label>
                        <div class="col-sm-10">
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>
                    </div>
                    <div class="row mb-3 text-center">
                        <div class="col-sm-12">
                            <button type="submit" class="btn btn-warning">confirm</button>
                        </div>
                    </div>

                </form><!-- End General Form Elements -->
            </div>
        </div>
        <img class="head1" src="{{ url('assets/img/psLogo.png') }}" alt="">
    </section><!-- End Hero Section -->

@endsection
