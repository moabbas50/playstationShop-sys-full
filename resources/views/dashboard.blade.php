@extends('layouts.layout')
@section('content')
    <!-- ======= Hero Section ======= -->
    <section id="hero" class="hero d-flex flex-column justify-content-center align-items-center" data-aos="fade"
        data-aos-delay="1000">


        <div class="main">
            <span style="--i:1;"><img src="{{ url('assets/img/1.webp') }}" alt=""></span>
            <span style="--i:2;"><img src="{{ url('assets/img/2.avif') }}" alt=""></span>
            <span style="--i:3;"><img src="{{ url('assets/img/3.jpg') }}" alt=""></span>
            <span style="--i:4;"><img src="{{ url('assets/img/4.jpg') }}" alt=""></span>
            <span style="--i:5;"><img src="{{ url('assets/img/5.avif') }}" alt=""></span>
            <span style="--i:6;"><img src="{{ url('assets/img/6.jpg') }}" alt=""></span>
            <span style="--i:7;"><img src="{{ url('assets/img/7.webp') }}" alt=""></span>
            <span style="--i:8;"><img src="{{ url('assets/img/8.avif') }}" alt=""></span>
            <span style="--i:9;"><img src="{{ url('assets/img/9.avif') }}" alt=""></span>
            <span style="--i:10;"><img src="{{ url('assets/img/10.avif') }}" alt=""></span>
            <span style="--i:11;"><img src="{{ url('assets/img/12.jpg') }}" alt=""></span>
            <span style="--i:12;"><img src="{{ url('assets/img/14.jpg') }}" alt=""></span>
            <span style="--i:13;"><img src="{{ url('assets/img/11.webp') }}" alt=""></span>
            <span style="--i:14;"><img src="{{ url('assets/img/15.webp') }}" alt=""></span>
            <span style="--i:15;"><img src="{{ url('assets/img/13.webp') }}" alt=""></span>
        </div>
        <img class="head1" src="{{ url('assets/img/logo-Spade.png') }}" alt="">
    </section><!-- End Hero Section -->

    <main id="main">

        <section id="gallery" class="gallery text-center">
            <div class="container-fluid">
                @if (Session::has('error'))
                    <div class="alert alert-danger">
                        {{ Session::get('error') }}
                    </div>
                @endif
                <h1>play</h1>

                <div class="row gy-4 justify-content-evenly ">

                    @foreach ($devices as $item)
                        @if ($item->available == true)
                            <div class="cardd" style="width: 13rem;hight:14rem; background: #bdffcb2a; ">
                            @elseif ($item->available == false)
                                <div class="cardd" style="width: 13rem;hight:14rem; background: #ff030333; ">
                        @endif
                        <img id="img" src="{{ url('assets/img/device.png') }}" class="card-img-top" alt="...">
                        <div class="card-body">
                            @php
                                $booking = DB::table('bookings')
                                    ->where('play_station_id', $item->id)
                                    ->where('status', 'in_progress')
                                    ->first();

                                $endTimeFull = null;
                                if ($booking) {
                                    $endtime = $booking->end_time;
                                    $today = \Carbon\Carbon::today()->toDateString(); // e.g. 2025-09-17
                                    $endTimeFull = \Carbon\Carbon::parse($today . ' ' . $endtime)->format(
                                        'Y-m-d\TH:i:s',
                                    );
                                    $endTime1 = \Carbon\Carbon::parse($today . ' ' . $endtime)->format('h:i A');
                                }
                            @endphp
                            @if ($booking && $booking->end_time)
                                <h5 class="text-center text-danger">{{ $endTime1 }}</h5>
                                <div id="countdown-{{ $item->id }}" class="text-danger fw-bold fs-4"></div>
                                <audio id="alarm-sound-{{ $item->id }}" src="{{ asset('assets/sounds/1.mp3') }}"
                                    preload="auto"></audio>

                                <script>
                                    const endTime{{ $item->id }} = new Date("{{ $endTimeFull }}").getTime();
                                    const countdown{{ $item->id }} = document.getElementById("countdown-{{ $item->id }}");
                                    const alarm{{ $item->id }} = document.getElementById("alarm-sound-{{ $item->id }}");

                                    const interval{{ $item->id }} = setInterval(() => {
                                        const now = new Date().getTime();
                                        const distance = endTime{{ $item->id }} - now;

                                        if (distance <= 0) {
                                            clearInterval(interval{{ $item->id }});
                                            countdown{{ $item->id }}.innerHTML = "⏳ Time is up!";

                                            // 🚨 Play sound
                                            alarm{{ $item->id }}.play().catch(err => console.log("Autoplay blocked:", err));

                                            // 🚨 Show alert
                                            alert("⏳ Time is up! The PlayStation session has ended.");

                                            fetch("{{ route('storeStep2_booking', $item->id) }}")
                                                .then(response => {
                                                    if (response.redirected) {
                                                        window.location.href = response.url;
                                                    }
                                                })
                                                .catch(error => console.error("Error:", error));
                                            return;
                                        }

                                        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                                        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                                        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                                        countdown{{ $item->id }}.innerHTML = hours + "h " + minutes + "m " + seconds + "s ";
                                    }, 1000);
                                </script>
                            @elseif ($booking && $booking->end_time == null)
                                <h5 class="text-center text-danger">open time</h5>
                            @else
                                <h5 class="text-center text-success">Avilable</h5>
                            @endif
                            <h5 class="card-title text-primary"> اسم الجهاز : {{ $item->name }}</h5>
                            <h5 class="card-text text-info"> نوع الجهاز :
                                {{ $item->model }}</h5>
                            <h5 class="card-text text-secondary"> سعر الساعه : {{ $item->hourly_rate }}</h5>
                            <form action="{{ route('storeStep1_booking', $item->id) }}">
                                @csrf
                                @if ($item->available == true)
                                    <div>

                                        <label for="duration">الوقت:</label>
                                        <select class="form-control" id="duration" name="duration">
                                            <option value="">open</option>
                                            <option value="30">30 دقيقه </option>
                                            <option value="60">ساعه</option>
                                            <option value="90">ساعه ونصف</option>
                                            <option value="120">ساعتين </option>
                                            <option value="150">ساعتين ونصف </option>
                                            <option value="180"> ثلاث ساعات</option>
                                        </select>
                                    </div>
                                    <button type="submit" class="btn btn-outline-warning"
                                        @if ($item->online === 0) disabled @endif>بدايه</button>
                                @endif
                                @if ($item->available == false)
                                    <a href="{{ route('storeStep2_booking', $item->id) }}"
                                        class="btn btn-warning">نهايه</a>
                                @endif
                            </form>
                        </div>
                </div>
                @endforeach
            </div>
            <hr>


            </div>
        </section><!-- End Gallery Section -->
    </main>
@endsection
