<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>PLAYSTATION</title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <!-- Favicons -->
    <link href="{{ asset('assets/img/logo.png') }}" rel="icon">
    <link href="{{ asset('assets/img/logo.png') }}" rel="logo">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,600;1,700&family=Inter:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&family=Cardo:ital,wght@0,400;0,700;1,400&display=swap"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/aos/aos.css') }}" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">
</head>

<body>

    <!-- ======= Header ======= -->
    <header id="header" class="header d-flex align-items-center fixed-top">
        <div class="container-fluid d-flex align-items-center justify-content-between">

            <a href="{{ route('dashboard')}}"  class="logo d-flex align-items-center  me-auto me-lg-0">
                <!-- Uncomment the line below if you also wish to use an image logo -->
                <img width='200' src="{{ url('assets/img/psLogo.png') }}" alt="">
                {{-- <i class="bi bi-camera"></i>
                <h1>PhotoFolio</h1> --}}
            </a>

            <nav id="navbar" class="navbar">
                <ul>
                    <li><a href="{{ route('dashboard') }}" class="active">الصفحه الرئيسيه</a></li>
                    <li><a href="{{ route('get_booking') }}" class="active"> الدخول ك ادمن</a></li>
                    <li>---------</li>
                    <li class="">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="nav-link collapsed" type="submit">
                                <i class="bi bi-box-arrow-in-right"></i>
                                <span>تسجيل الخروج</span>
                            </button>
                        </form>
                    </li><!-- End Login Page Nav -->


                </ul>
            </nav><!-- .navbar -->

            <div class="header-social-links">
                {{-- <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
                <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></a> --}}
                <a href="https://wa.me/201030260510" class="whatsapp"><i class="bi bi-whatsapp"></i></a>
            </div>
            <i class="mobile-nav-toggle mobile-nav-show bi bi-list"></i>
            <i class="mobile-nav-toggle mobile-nav-hide d-none bi bi-x"></i>

        </div>
    </header><!-- End Header -->
    @yield('content')
    <!-- ======= Footer ======= -->
    <footer id="footer" class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <img width='300' src="{{ url('assets/img/psLogo.png') }}" alt="">
                    <p>للتواصل مع مبرمجي السيستم عن طريق الرقم او لينك الواتس أب</p>
                </div>
                <div class="col-lg-3 ">
                    <h4>للتواصل</h4>
                    <hr>

                    <h6><i class="bi bi-telephone-fill"></i> <a href=""> 01030260510</a></h6>
                    <h6> <a href="https://wa.me/+201030260510" class="whatsapp"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>
            <hr>
        </div>

        <div class="container">
            <div class="copyright">
                &copy; Copyright <strong><span>Mohamed Abbas</span></strong>. All Rights Reserved
            </div>
            <div class="credits">
                Designed by <a href="https://wa.me/+201030260510">MOHAMED ABBAS</a>
            </div>
        </div>
    </footer><!-- End Footer -->

    <a href="#" class="scroll-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    {{-- <div id="preloader">
        <div class="line"></div>
    </div> --}}

    <!-- Vendor JS Files -->
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/aos/aos.js') }}"></script>

    <!-- Template Main JS File -->
    <script src="assets/js/main.js"></script>

</body>

</html>
