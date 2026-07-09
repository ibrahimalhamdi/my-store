<!-- بداية رأس الصفحة -->
<div class="page-main-header">
    <div class="main-header-right row">
        <!-- الشعار على الأجهزة الصغيرة -->
        <div class="main-header-left d-lg-none w-auto">
            <div class="logo-wrapper">
                <a href="index.html">
                    <img class="blur-up lazyloaded d-block d-lg-none"
                        src="assets/images/dashboard/multikart-logo-black.png" alt="">
                </a>
            </div>
        </div>

        <!-- زر القائمة الجانبية على الجوال -->
        <div class="mobile-sidebar w-auto">
            <div class="media-body text-end switch-sm">
                <label class="switch">
                    <a href="javascript:void(0)">
                        <i id="sidebar-toggle" data-feather="align-left"></i>
                    </a>
                </label>
            </div>
        </div>

        <!-- القائمة العلوية اليمنى -->
        <div class="nav-right col">
            <ul class="nav-menus">
                <!-- البحث -->
                <li>
                    <form class="form-inline search-form">
                        <div class="form-group">
                            <input class="form-control-plaintext" type="search" placeholder="بحث..">
                            <span class="d-sm-none mobile-search">
                                <i data-feather="search"></i>
                            </span>
                        </div>
                    </form>
                </li>

                <!-- تكبير الشاشة -->
                <li>
                    <a class="text-dark" href="#!" onclick="javascript:toggleFullScreen()">
                        <i data-feather="maximize-2"></i>
                    </a>
                </li>

                <!-- اختيار اللغة -->
                <li class="onhover-dropdown">
                    <a class="txt-dark" href="javascript:void(0)">
                        <h6>EN</h6>
                    </a>
                    <ul class="language-dropdown onhover-show-div p-20">
                        <li>
                            <a href="javascript:void(0)" data-lng="en">
                                <i class="flag-icon flag-icon-is"></i>الإنجليزية</a>
                        </li>
                        <li>
                            <a href="javascript:void(0)" data-lng="es">
                                <i class="flag-icon flag-icon-um"></i>الإسبانية</a>
                        </li>
                        <li>
                            <a href="javascript:void(0)" data-lng="pt">
                                <i class="flag-icon flag-icon-uy"></i>البرتغالية</a>
                        </li>
                        <li>
                            <a href="javascript:void(0)" data-lng="fr">
                                <i class="flag-icon flag-icon-nz"></i>الفرنسية</a>
                        </li>
                    </ul>
                </li>

                <!-- الإشعارات -->
                <li class="onhover-dropdown">
                    <i data-feather="bell"></i>
                    <span class="badge badge-pill badge-primary pull-right notification-badge">3</span>
                    <span class="dot"></span>
                    <ul class="notification-dropdown onhover-show-div p-0">
                        <li>إشعارات <span class="badge badge-pill badge-primary pull-right">3</span></li>
                        <li>
                            <div class="media">
                                <div class="media-body">
                                    <h6 class="mt-0">
                                        <span>
                                            <i class="shopping-color" data-feather="shopping-bag"></i>
                                        </span>طلبك جاهز للشحن..!
                                    </h6>
                                    <p class="mb-0">Lorem ipsum dolor sit amet, consectetuer.</p>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="media">
                                <div class="media-body">
                                    <h6 class="mt-0 txt-success">
                                        <span>
                                            <i class="download-color font-success" data-feather="download"></i>
                                        </span>اكتمل التحميل
                                    </h6>
                                    <p class="mb-0">Lorem ipsum dolor sit amet, consectetuer.</p>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="media">
                                <div class="media-body">
                                    <h6 class="mt-0 txt-danger">
                                        <span>
                                            <i class="alert-color font-danger" data-feather="alert-circle"></i>
                                        </span>250 ميجابايت من الملفات المهملة
                                    </h6>
                                    <p class="mb-0">Lorem ipsum dolor sit amet, consectetuer.</p>
                                </div>
                            </div>
                        </li>
                        <li class="txt-dark"><a href="javascript:void(0)">عرض كل</a> الإشعارات</li>
                    </ul>
                </li>

                <!-- الرسائل -->
                <li>
                    <a href="javascript:void(0)">
                        <i class="right_side_toggle" data-feather="message-square"></i>
                        <span class="dot"></span>
                    </a>
                </li>

                <!-- الملف الشخصي -->
                <li class="onhover-dropdown">
                    <div class="media align-items-center">
                        <img class="align-self-center pull-right img-50 blur-up lazyloaded"
                            src="assets/images/dashboard/user3.png" alt="header-user">
                        <div class="dotted-animation">
                            <span class="animate-circle"></span>
                            <span class="main-circle"></span>
                        </div>
                    </div>
                    <ul class="profile-dropdown onhover-show-div p-20 profile-dropdown-hover">
                        <li>
                            <a href="javascript:void(0)">
                                <i data-feather="user"></i>تعديل الملف الشخصي
                            </a>
                        </li>
                        <li>
                            <a href="javascript:void(0)">
                                <i data-feather="mail"></i>الوارد
                            </a>
                        </li>
                        <li>
                            <a href="javascript:void(0)">
                                <i data-feather="lock"></i>قفل الشاشة
                            </a>
                        </li>
                        <li>
                            <a href="javascript:void(0)">
                                <i data-feather="settings"></i>الإعدادات
                            </a>
                        </li>
                        <li>
                            <a href="javascript:void(0)">
                                <i data-feather="log-out"></i>تسجيل الخروج
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>

            <!-- أيقونة المزيد للأجهزة الصغيرة -->
            <div class="d-lg-none mobile-toggle pull-right">
                <i data-feather="more-horizontal"></i>
            </div>
        </div>
    </div>
</div>
<!-- نهاية رأس الصفحة -->