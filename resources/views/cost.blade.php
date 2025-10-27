@extends('layouts.layout')
@section('content')
    <main id="main" class="">

        <section id="gallery" class="gallery text-center ppppp">
            <div class="container-fluid">
                @if (Session::has('error'))
                    <div class="alert alert-danger">
                        {{ Session::get('error') }}
                    </div>
                @endif
                <h1>الحساب</h1>

                <div class="row gy-4 justify-content-evenly ">
                    <div class="cardd" style="width: 18rem;background: #6d6d6d48; ">
                        <img src="{{ url('assets/img/psLogo.png') }}" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title text-info">اسم الجهاز : {{ $booking->playStation->name }}</h5>
                            <h5 class="card-title"> بدايه: {{ $booking->start_time }}</h5>
                            <h5 class="card-text"> نهايه : {{ $booking->end_time }}</h5>
                            @php
                                $hours = floor($booking->total_time);
                                $minutes = round(($booking->total_time - $hours) * 60);
                                if ($minutes == 60) {
                                    $hours++;
                                    $minutes = 0;
                                }

                                $time = sprintf('%02d:%02d', $hours, $minutes);
                            @endphp

                            <h5 class="card-text">المدة : {{ $time }}</h5>
                            <h5 class="card-text"> تكلفة : {{ $booking->amount }}</h5>
                            <a href="{{ route('dashboard') }}" class="btn btn-secondary">تم الدفع</a>
                        </div>
                    </div>
                </div>
                <hr>
            </div>
        </section><!-- End Gallery Section -->
    </main>
@endsection
