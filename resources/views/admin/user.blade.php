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

        <div class="container-fluid d-flex flex-row text-center">
            @foreach ($users as $item)
                <div class="cardd" style="width: 18rem; ">
                    <img src="{{ url('assets/img/user.png') }}" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title"> اسم المستخدم  : {{ $item->name }}</h5>
                        <h5 class="card-text"> ايميل المستخدم  : {{ $item->email }}</h5>
                        @if ($item->is_admin==true)
                        <h5 class="card-text"> الادمن </h5>
                        @endif
                        <a href="{{ route('delete_user',$item->id) }}" class="btn btn-outline-danger">مسح</a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection
