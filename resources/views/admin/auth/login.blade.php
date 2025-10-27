@extends('admin.layouts.loglayout')
@section('content')
    <section id="hero" class="hero d-flex flex-column justify-content-center " data-aos="fade"
        data-aos-delay="1000">
        <div class="pagetitle text-center">
            <h1>Playstation</h1>

            {{-- <img width="250" src="{{ url('admin/assets/img//card.jpg') }}" alt=""> --}}
            <h1 class="mt-5">تسجيل الدخول</h1>
            @if ($errors->any())
                @foreach ($errors->all() as $error)
                    <li class="text-danger">{{ $error }}</li>
                @endforeach
            @endif
        </div><!-- End Page Title -->
        <!-- General Form Elements -->
        <div class="row d-flex mt-5 justify-content-center">
            <div class="col-lg-8">
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="row mb-3">
                        <label for="inputEmail" class="col-sm-2 col-form-label">اسم المستخدم</label>
                        <div class="col-sm-10">
                            <input type="text" name="name" class="form-control">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="inputPassword" class="col-sm-2 col-form-label">الرمز السري</label>
                        <div class="col-sm-10">
                            <input type="password" name="password" class="form-control">
                        </div>
                    </div>
                    <div class="flex items-center justify-end mt-4">
                        @if (Route::has('password.request'))
                            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                href="{{ route('password.request') }}">
                                {{ __('نسيت الرمز السري ؟') }}
                            </a>
                        @endif
                    </div>
                    <div class="row mb-3 text-center">
                        <div class="col-sm-12">
                            <button type="submit" class="btn btn-warning">تسجيل دخول</button>
                        </div>
                    </div>

                </form><!-- End General Form Elements -->
            </div>
        </div>
        <img class="head1" src="{{ url('assets/img/psLogo.png') }}" alt="">
    </section><!-- End Hero Section -->

@endsection
