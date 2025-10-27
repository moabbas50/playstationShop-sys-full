@extends('admin.layouts.layout')
@section('content')


    <section id="hero" class="hero d-flex flex-column justify-content-center " data-aos="fade" data-aos-delay="1000">
        <div class="pagetitle text-center">

            {{-- <img width="250" src="{{ url('admin/assets/img//card.jpg') }}" alt=""> --}}
            <h1 class="mt-5">تعديل و تحديث بيانات الاجهزه</h1>
            @if ($errors->any())
                @foreach ($errors->all() as $error)
                    <li class="text-danger">{{ $error }}</li>
                @endforeach
            @endif
            @if (Session::has('done'))
                <div class="alert alert-success">
                    {{ Session::get('done') }}
                </div>
            @endif
        </div><!-- End Page Title -->
        <!-- General Form Elements -->
        <div class="row d-flex mt-5 justify-content-center">
            <div class="col-lg-8">
                <!-- General Form Elements -->
                <form method="POST" action="{{ route('update_devices', $device->id) }}">
                    @csrf
                    <div class="row mb-3">
                        <label for="inputText" class="col-sm-2 col-form-label">اسم الحهاز </label>
                        <div class="col-sm-8">
                            <input type="text" name='name' class="form-control" value="{{ $device->name }}">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="inputText" class="col-sm-2 col-form-label">نوع الجهاز</label>
                        <div class="col-sm-8">
                            <input type="text" name='model' class="form-control" value="{{ $device->model }}">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="inputText" class="col-sm-2 col-form-label">سعر الساعه</label>
                        <div class="col-sm-8">
                            <input type="number" name='hourly_rate' class="form-control" step="0.01" min="0"
                                value="{{ $device->hourly_rate }}">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="device_ip" class="col-sm-2 col-form-label">Device IP</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" name="device_ip" placeholder="192.168.1.50"   value="{{ $device->device_ip}}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="mac_address" class="col-sm-2 col-form-label">MAC Address</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" name="mac_address" placeholder="20:3D:BD:7A:9F:22"
                                value="{{ $device->mac_address}}">
                        </div>
                    </div>
                    <div class="row mb-3 text-center">
                        <div class="col-sm-10">
                            <button type="submit" class="btn btn-outline-light">تعديل</button>
                        </div>
                    </div>
                </form><!-- End General Form Elements -->
            </div>
        </div>
    </section>
@endsection
