<!-- بدء الشريط الجانبي -->
<div class="page-sidebar">
    <div class="main-header-left d-none d-lg-block">
        <div class="logo-wrapper">
            <a href="index.html">
                <img class="d-none d-lg-block blur-up lazyloaded" src="assets/images/dashboard/multikart-logo.png"
                    alt="الشعار">
            </a>
        </div>
    </div>
    <div class="sidebar custom-scrollbar">
        <a href="javascript:void(0)" class="sidebar-back d-lg-none d-block">
            <i class="fa fa-times" aria-hidden="true"></i>
        </a>
        <div class="sidebar-user">
            <img class="img-60" src="assets/images/dashboard/user3.jpg" alt="صورة المستخدم">
            <div>
                <h6 class="f-14">جون</h6>
                <p>المدير العام</p>
            </div>
        </div>
        <ul class="sidebar-menu">
            <li>
                <a class="sidebar-header" href="index.html">
                    <i data-feather="home"></i>
                    <span>لوحة التحكم</span>
                </a>
            </li>

            <li>
                <a class="sidebar-header" href="javascript:void(0)">
                    <i data-feather="box"></i>
                    <span>المنتجات</span>
                    <i class="fa fa-angle-right pull-right"></i>
                </a>

                <ul class="sidebar-submenu">
                    <li>
                        <a href="javascript:void(0)">
                            <i class="fa fa-circle"></i>
                            <span>الرقمية</span>
                            <i class="fa fa-angle-right pull-right"></i>
                        </a>

                        <ul class="sidebar-submenu">
                            <li>
                                <a href="{{ route('category.view') }}">
                                    <i class="fa fa-circle"></i>الأقسام
                                </a>
                            </li>
                            <li>
                                <a href="{{route('subcategory.view') }}">
                                    <i class="fa fa-circle"></i>الأقسام الفرعية
                                </a>
                            </li>
                            <li>
                                <a href="{{route('BrandView') }}">
                                    <i class="fa fa-circle"></i>قائمة البراند
                                </a>
                            </li>
                            <li>
                                <a href="product-listdigital.html">
                                    <i class="fa fa-circle"></i>قائمة المنتجات
                                </a>
                            </li>
                            <li>
                                <a href="add-digital-product.html">
                                    <i class="fa fa-circle"></i>إضافة منتج
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li>
                        <a href="product-review.html">
                            <i class="fa fa-circle"></i>
                            <span>مراجعات المنتجات</span>
                        </a>
                    </li>
                </ul>
            </li>

            <li>
                <a class="sidebar-header" href="javascript:void(0)">
                    <i data-feather="archive"></i>
                    <span>الطلبات</span>
                    <i class="fa fa-angle-right pull-right"></i>
                </a>

                <ul class="sidebar-submenu">
                    <li>
                        <a href="order-list.html">
                            <i class="fa fa-circle"></i>
                            <span>قائمة الطلبات</span>
                        </a>
                    </li>
                    <li>
                        <a href="order-tracking.html">
                            <i class="fa fa-circle"></i>
                            <span>تتبع الطلب</span>
                        </a>
                    </li>
                    <li>
                        <a href="order-detail.html">
                            <i class="fa fa-circle"></i>
                            <span>تفاصيل الطلب</span>
                        </a>
                    </li>
                </ul>
            </li>

            <li>
                <a class="sidebar-header" href="javascript:void(0)">
                    <i data-feather="dollar-sign"></i>
                    <span>المبيعات</span>
                    <i class="fa fa-angle-right pull-right"></i>
                </a>
                <ul class="sidebar-submenu">
                    <li>
                        <a href="order.html">
                            <i class="fa fa-circle"></i>الطلبات
                        </a>
                    </li>
                    <li>
                        <a href="transactions.html">
                            <i class="fa fa-circle"></i>المعاملات
                        </a>
                    </li>
                </ul>
            </li>

            <li>
                <a class="sidebar-header" href="javascript:void(0)">
                    <i data-feather="tag"></i>
                    <span>الكوبونات</span>
                    <i class="fa fa-angle-right pull-right"></i>
                </a>
                <ul class="sidebar-submenu">
                    <li>
                        <a href="coupon-list.html">
                            <i class="fa fa-circle"></i>قائمة الكوبونات
                        </a>
                    </li>
                    <li>
                        <a href="coupon-create.html">
                            <i class="fa fa-circle"></i>إنشاء كوبون
                        </a>
                    </li>
                </ul>
            </li>

            <li>
                <a class="sidebar-header" href="javascript:void(0)">
                    <i data-feather="clipboard"></i>
                    <span>الصفحات</span>
                    <i class="fa fa-angle-right pull-right"></i>
                </a>
                <ul class="sidebar-submenu">
                    <li>
                        <a href="pages-list.html">
                            <i class="fa fa-circle"></i>قائمة الصفحات
                        </a>
                    </li>
                    <li>
                        <a href="page-create.html">
                            <i class="fa fa-circle"></i>إنشاء صفحة
                        </a>
                    </li>
                </ul>
            </li>

            <li>
                <a class="sidebar-header" href="media.html">
                    <i data-feather="camera"></i>
                    <span>الوسائط</span>
                </a>
            </li>

            <li>
                <a class="sidebar-header" href="javascript:void(0)">
                    <i data-feather="align-left"></i>
                    <span>القوائم</span>
                    <i class="fa fa-angle-right pull-right"></i>
                </a>
                <ul class="sidebar-submenu">
                    <li>
                        <a href="menu-list.html">
                            <i class="fa fa-circle"></i>قوائم العرض
                        </a>
                    </li>
                    <li>
                        <a href="create-menu.html">
                            <i class="fa fa-circle"></i>إنشاء قائمة
                        </a>
                    </li>
                </ul>
            </li>

            <li>
                <a class="sidebar-header" href="javascript:void(0)">
                    <i data-feather="user-plus"></i>
                    <span>المستخدمون</span>
                    <i class="fa fa-angle-right pull-right"></i>
                </a>
                <ul class="sidebar-submenu">
                    <li>
                        <a href="user-list.html">
                            <i class="fa fa-circle"></i>قائمة المستخدمين
                        </a>
                    </li>
                    <li>
                        <a href="create-user.html">
                            <i class="fa fa-circle"></i>إضافة مستخدم
                        </a>
                    </li>
                </ul>
            </li>

            <li>
                <a class="sidebar-header" href="javascript:void(0)">
                    <i data-feather="users"></i>
                    <span>الموردون</span>
                    <i class="fa fa-angle-right pull-right"></i>
                </a>
                <ul class="sidebar-submenu">
                    <li>
                        <a href="list-vendor.html">
                            <i class="fa fa-circle"></i>قائمة الموردين
                        </a>
                    </li>
                    <li>
                        <a href="create-vendors.html">
                            <i class="fa fa-circle"></i>إضافة مورد
                        </a>
                    </li>
                </ul>
            </li>

            <li>
                <a class="sidebar-header" href="javascript:void(0)">
                    <i data-feather="chrome"></i>
                    <span>الإعدادات المحلية</span>
                    <i class="fa fa-angle-right pull-right"></i>
                </a>
                <ul class="sidebar-submenu">
                    <li>
                        <a href="translations.html"><i class="fa fa-circle"></i>الترجمات</a>
                    </li>
                    <li>
                        <a href="currency-rates.html"><i class="fa fa-circle"></i>أسعار العملات</a>
                    </li>
                    <li>
                        <a href="taxes.html"><i class="fa fa-circle"></i>الضرائب</a>
                    </li>
                </ul>
            </li>

            <li>
                <a class="sidebar-header" href="support-ticket.html">
                    <i data-feather="phone"></i>
                    <span>تذاكر الدعم</span>
                </a>
            </li>

            <li>
                <a class="sidebar-header" href="reports.html">
                    <i data-feather="bar-chart"></i>
                    <span>التقارير</span>
                </a>
            </li>

            <li>
                <a class="sidebar-header" href="javascript:void(0)">
                    <i data-feather="settings"></i>
                    <span>الإعدادات</span>
                    <i class="fa fa-angle-right pull-right"></i>
                </a>
                <ul class="sidebar-submenu">
                    <li>
                        <a href="profile.html"><i class="fa fa-circle"></i>الملف الشخصي</a>
                    </li>
                </ul>
            </li>

            <li>
                <a class="sidebar-header" href="invoice.html">
                    <i data-feather="archive"></i>
                    <span>الفواتير</span>
                </a>
            </li>

            <li>
                <a class="sidebar-header" href="forgot-password.html">
                    <i data-feather="key"></i>
                    <span>نسيت كلمة المرور</span>
                </a>
            </li>

            <li>
                <a class="sidebar-header" href="login.html">
                    <i data-feather="log-in"></i>
                    <span>تسجيل الدخول</span>
                </a>
            </li>
        </ul>
    </div>
</div>
<!-- نهاية الشريط الجانبي -->