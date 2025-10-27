@extends('admin.layouts.layout')
@section('content')
    <section id="hero" class="hero d-flex flex-column justify-content-center " data-aos="fade" data-aos-delay="1000">
        <div class="pagetitle text-center">
            <h1>Playstation</h1>

            {{-- <img width="250" src="{{ url('admin/assets/img//card.jpg') }}" alt=""> --}}
            <h1 class="mt-5"> انشاء حساب</h1>
            @if ($errors->any())
                @foreach ($errors->all() as $error)
                    <li class="text-danger">{{ $error }}</li>
                @endforeach
            @endif
        </div><!-- End Page Title -->
        <!-- General Form Elements -->
        <div class="row d-flex mt-5 justify-content-center">
            <div class="col-lg-8">
                <form method="POST" action="{{ route('registered') }}">
                    @csrf
                    <div class="row mb-3">
                        <label for="inputEmail" class="col-sm-2 col-form-label">الايميل</label>
                        <div class="col-sm-10">
                            <input type="email" name="email" class="form-control">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="inputName" class="col-sm-2 col-form-label">الاسم</label>
                        <div class="col-sm-10">
                            <input type="text" name="name" class="form-control">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="inputPassword" class="col-sm-2 col-form-label">الرقم السري</label>
                        <div class="col-sm-10">
                            <input type="password" name="password" class="form-control">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="password_confirmation" class="col-sm-2 col-form-label">تأكيد الرقم السري</label>
                        <div class="col-sm-10">
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>
                    </div>
                    <div class="row mb-3 text-center">
                        <div class="col-sm-12">
                            <button type="submit" class="btn btn-primary">تسجيل</button>
                        </div>
                    </div>

                </form><!-- End General Form Elements -->
            </div>
        </div>
    @endsection
