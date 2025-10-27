@extends('admin.layouts.layout')
@section('content')
    <section id="hero" class="hero d-flex flex-column justify-content-center  " data-aos="fade" data-aos-delay="1000">
        <div class="pagetitle text-center">

            {{-- <img width="250" src="{{ url('admin/assets/img//card.jpg') }}" alt=""> --}}
            <h1 class="mt-5">الاجهزه </h1>
            <a href="{{ route('create_devices') }}">اضافة جهاز جديد</a>
            @if (Session::has('status'))
                <div class="alert alert-secondary">
                    {{ Session::get('status') }}
                </div>
            @endif
        </div><!-- End Page Title -->

        <div class="container-fluid d-flex flex-row text-center row ">
            @foreach ($devices as $item)
                <div class="cardd mx-3 text-bg-secondary p-3" style="width: 16rem; ">
                    <img id='img' src="{{ url('assets/img/device.png') }}" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title text-success-emphasis"> اسم الجهاز  : {{ $item->name }}</h5>
                        <h5 class="card-text text-primary-emphasis"> نوع الجهاز  : {{ $item->model }}</h5>
                        <h5 class="card-text text-danger-emphasis"> سعر الساعه : {{ $item->hourly_rate }}</h5>
                         <h5 class="card-text text-warning"> device_ip: {{ $item->device_ip }}</h5>
                          <h5 class="card-text text-warning-emphasis"> mac_address: {{ $item->mac_address }}</h5>
                        <a href="{{ route('edit_devices',$item->id)}}" class="btn btn-outline-warning">تعديل</a>
                        <a href="{{ route('delete_devices',$item->id) }}" class="btn btn-outline-danger">مسح</a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection
