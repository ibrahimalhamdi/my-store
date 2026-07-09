<!DOCTYPE html>
<html lang="en">

<head>

    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="description" content="multikart">
    <meta name="keywords" content="multikart">
    <meta name="author" content="multikart">
    <link rel="icon" href="assets/site/assets/images/favicon.png" type="image/x-icon">
    <link rel="shortcut icon" href="assets/site/assets/images/favicon.png" type="image/x-icon">
    <title>mystore</title>
    {{-- --}}
    <!-- أيقونات -->
    <link href="https:/cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    {{-- --}}
    <!--Google font-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap">


    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" />

    <!-- Icons -->
    <link rel="stylesheet" type="text/css" href="{{asset('assets/site/assets/css/vendors/font-awesome.css') }}">

    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">


    <!-- Slick slider css -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/site/assets/css/vendors/slick.css') }}">

    <!-- Animate icon -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/site/assets/css/vendors/animate.css') }}">

    <!-- Themify icon -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/site/assets/css/vendors/themify-icons.css') }}">

    <!-- Bootstrap css -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/site/assets/css/vendors/bootstrap.css') }}">

    <!-- Theme css -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/site/assets/css/style.css') }}">
    <!-- Price range icon -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/site/assets/css/vendors/price-range.css') }}">


    {{--
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/site/style.css') }}"> --}}

</head>




<body class="theme-color-1">
    <!-- header start -->
    @include('site.includes.header')

    <!-- section start  -->
    @yield('content')

    <!-- Footer Section Start -->
    @include('site.includes.footer')


    <!-- tap to top -->
    <div class="tap-top top-cls">
        <div>
            <i class="ri-arrow-up-double-line"></i>
        </div>
    </div>
    <!-- tap to top end -->

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    {{--
    <script src="{{ asset('js.js') }}"></script> --}}

    <!-- latest jquery-->
    <script src="{{ asset('assets/site/assets/js/jquery-3.3.1.min.js') }}"></script>

    <!-- fly cart ui jquery-->
    <script src="{{ asset('assets/site/assets/js/jquery-ui.min.js') }}"></script>

    <!-- exitintent jquery-->
    <script src="{{ asset('assets/site/assets/js/jquery.exitintent.js') }}"></script>
    <script src="{{ asset('assets/site/assets/js/exit.js') }}"></script>

    <!-- slick js-->
    <script src="{{ asset('assets/site/assets/js/slick.js') }}"></script>

    <!-- menu js-->
    <script src="{{ asset('assets/site/assets/js/menu.js') }}"></script>

    <!-- lazyload js-->
    <script src="{{ asset('assets/site/assets/js/lazysizes.min.js') }}"></script>

    <!-- Bootstrap js-->
    <script src="{{ asset('assets/site/assets/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Bootstrap Notification js-->
    <script src="{{ asset('assets/site/assets/js/bootstrap-notify.min.js') }}"></script>

    <!-- Fly cart js-->
    <script src="{{ asset('assets/site/assets/js/fly-cart.js') }}"></script>

    <!-- sticky cart bottom js-->
    <script src="{{ asset('assets/site/assets/js/sticky-cart-bottom.js') }}"></script>

    <!-- price range js -->
    <script src="{{ asset('assets/site/assets/js/price-range.js') }}"></script>

    <!-- Theme js-->
    <script src="{{ asset('assets/site/assets/js/theme-setting.js') }}"></script>
    <script src="{{ asset('assets/site/assets/js/script.js') }}"></script>

    <script>
        $(window).on('load', function () {
            setTimeout(function () {
                $('#exampleModal').modal('show');
            }, 2500);
        });

        function openSearch() {
            document.getElementById("search-overlay").style.display = "block";
        }

        function closeSearch() {
            document.getElementById("search-overlay").style.display = "none";
        }
    </script>

    <script>
        $(document).ready(function () {
            $(".hero-slider").owlCarousel({
                items: 1,
                loop: true,
                autoplay: true,
                autoplayTimeout: 4000,
                nav: true,
                dots: true
            });
        });
    </script>




    {{-- الالوان --}}
    {{--
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script> --}}
    <script>
        // شغّل بعد تحميل الصفحة أو ضعه بعد سطر jQuery مباشرة
        $(function () {
            $(document).on('click', '.show-more-colors', function (e) {
                e.preventDefault();
                var $btn = $(this);
                var $panel = $btn.closest('.color-panel');
                var $extras = $panel.find('.extra-color');

                if (!$extras.length) return; // لا توجد ألوان إضافية

                var hidden = $extras.first().hasClass('d-none');
                if (hidden) {
                    $extras.removeClass('d-none');     // اعرض الألوان
                    $btn.text('إخفاء');                // غيّر النص
                } else {
                    $extras.addClass('d-none');        // اخفِ الألوان
                    $btn.text('+' + $extras.length);   // ارجع النص إلى +X
                }
            });
        });
    </script>

</body>

</html>
