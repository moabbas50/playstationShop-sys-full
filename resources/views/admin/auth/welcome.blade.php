@extends('admin.layouts.layout')
@section('content')
    <!-- ======= Hero Section ======= -->
    <section id="hero" class="hero d-flex flex-column justify-content-center align-items-center" data-aos="fade"
        data-aos-delay="1000">
        @if (Route::has('login'))
        <div class="sm:fixed sm:top-0 sm:right-0 p-6 text-right">
            @auth
                <a href="{{ url('/dashboard') }}" class="font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Dashboard</a>
            @else
           
                <a href="{{ route('login') }}" class="font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Log in</a>

                @if (Route::has('register'))
                <br>
                <br>
                <br>
                   
                @endif
            @endauth
        </div>
    @endif
        <img class="head1" src="{{ url('assets/img/logo-Spade.png') }}" alt="">
    </section><!-- End Hero Section -->

    <main id="main" data-aos="fade" data-aos-delay="800">
        <section id="gallery" class="gallery text-center">
            <div class="container-fluid">

            </div>
        </section><!-- End Gallery Section -->
    </main>
@endsection
