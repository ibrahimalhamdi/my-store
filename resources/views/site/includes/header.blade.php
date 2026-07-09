<header>
    <div class="top-header">
        <div class="mobile-fix-option"></div>
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="header-contact">
                        <ul>
                            <li>مرحبا بك في تك ستور</li>
                            <li><i class="ri-phone-fill"></i> للاتصال:774439404 </li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6 text-end">
                    <ul class="header-dropdown">
                        <li class="mobile-wishlist">
                            <a href=""><i class="ri-heart-fill"></i>
                            </a>
                        </li>
                        {{-- account --}}
                        <li class="onhover-dropdown mobile-account">
                            <i class="ri-user-fill"></i>
                            {{-- إظهار اسم المستخدم إذا مسجل دخول --}}
                            @auth
                                {{ Auth::user()->name }}
                            @else
                                حسابي
                            @endauth

                            <ul class="onhover-show-div">
                                {{-- إذا لم يسجل الدخول --}}
                                @guest
                                    @if (Route::has('login'))
                                        <li>
                                            <a href="{{ route('login') }}" class="btn loagout-btn">
                                                <i class="ri-login-box-line"></i> تسجيل الدخول
                                            </a>
                                        </li>
                                    @endif
                                    @if (Route::has('register'))
                                        <li>
                                            <a href="{{ route('register') }}" class="btn loagout-btn">
                                                <i class="ri-user-add-line"></i> تسجيل
                                            </a>
                                        </li>
                                    @endif
                                @else
                                    {{-- إذا مسجل دخول --}}
                                    <li>
                                        <a href="{{ route('dashboard') }}" class="btn loagout-btn">
                                            <i class="ri-dashboard-line"></i> لوحة التحكم
                                        </a>
                                    </li>
                                    <li role="presentation">
                                        <a href="#logout" data-bs-toggle="modal" class="btn loagout-btn">
                                            <i class="ri-logout-box-r-line"></i> تسجيل الخروج
                                        </a>
                                    </li>
                                @endguest
                            </ul>
                        </li>
                        {{-- account --}}
                        @include('profile.partials.logout')
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="main-menu">
                    <div class="menu-left">
                        <div class="brand-logo">
                            <a href="">
                                <img src="assets/site/assets/images/logo.png" class="img-fluid blur-up lazyloaded"
                                    alt="">
                            </a>
                        </div>
                    </div>
                    <div class="menu-right pull-right">
                        <div>
                            <nav id="main-nav">
                                <div class="toggle-nav"><i class="ri-bar-chart-horizontal-line sidebar-bar"></i>
                                </div>
                                <ul id="main-menu" class="sm pixelstrap sm-horizontal"
                                    data-smartmenus-id="17531246203159297">
                                    <li class="mobile-box">
                                        <div class="mobile-back text-end">Menu<i class="ri-close-line"></i></div>
                                    </li>
                                    <li><a href="">الرئيسية</a></li>
                                    <li><a href="{{route('products') }}">المنتجات<span></span></a>
                                    </li>
                                    <li><a class="has-submenu" id="sm-17531246203159297-7" aria-haspopup="true"
                                            aria-controls="sm-17531246203159297-8" aria-expanded="false">الصفحات<span
                                                class="sub-arrow"></span></a>
                                        {{-- <ul id="sm-17531246203159297-8" role="group" aria-hidden="true"
                                            aria-labelledby="sm-17531246203159297-7" aria-expanded="false">
                                            <li>
                                                <a href="#!" class="has-submenu" id="sm-17531246203159297-11"
                                                    aria-haspopup="true" aria-controls="sm-17531246203159297-12"
                                                    aria-expanded="false">الحساب<span class="sub-arrow"></span></a>
                                                <ul id="sm-17531246203159297-12" role="group" aria-hidden="true"
                                                    aria-labelledby="sm-17531246203159297-11" aria-expanded="false">
                                                    <li><a href="/profile">الملف الشخصي</a></li>
                                                    <li><a href="">المفضلة</a></li>
                                                    <li><a href="">السلة</a></li>
                                                    <li><a href="/dashboard">حسابي</a></li>
                                                    <li><a href="/contact">تواصل معنا</a></li>
                                                    <li><a href="/forget_pwd">نسيت كلمة السر</a></li>
                                                    <li><a href="">الدفع</a></li>
                                                    <li><a href="/order-success">order success</a></li>
                                                    <li><a href="/order-tracking">order tracking<span
                                                                class="new-tag">new</span></a></li>
                                                </ul>
                                            </li>
                                            <li><a href="">البحث</a></li>
                                            <li><a href="/review">التعليقات</a>
                                            </li>
                                            <li><a href="/compare">المقارنه</a>
                                            </li>
                                            <li><a href="/about">من نحن</a></li>
                                            <li><a href="faq.html">FAQ</a></li>
                                        </ul> --}}
                                    </li>
                                </ul>
                            </nav>
                        </div>
                        <div>
                            <div class="icon-nav">
                                <ul>
                                    <li class="onhover-div mobile-search">
                                        <div data-bs-toggle="modal" data-bs-target="#searchModal">
                                            <i class="ri-search-line"></i>
                                        </div>
                                    </li>

                                    <li class="onhover-div mobile-setting">
                                        <div><i class="ri-equalizer-line"></i></div>
                                        <div class="show-div setting">
                                            <h6>اللغة</h6>
                                            <ul>
                                                <li><a href="#!">عربي</a></li>
                                                <li><a href="#!">english</a></li>
                                            </ul>
                                            <h6>العملة</h6>
                                            <ul class="list-inline">
                                                <li><a href="#!"> ريال يمني</a></li>
                                                <li><a href="#!">ريال سعودي</a></li>
                                                <li><a href="#!">دولار </a></li>
                                            </ul>
                                        </div>
                                    </li>
                                    <li class="onhover-div mobile-cart">
                                        <div data-bs-toggle="offcanvas" data-bs-target="#cartOffcanvas">
                                            <i class="ri-shopping-cart-line"></i>
                                        </div>
                                        <span
                                            class="cart_qty_cls">{{ isset($cartItems) ? count($cartItems) : 0 }}</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
