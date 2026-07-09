@extends('layouts.site')
@section('content')

    <div class="top-promo-bar">
        <span class="icon-left">🔥</span>
        <span class="icon-right">🎁</span>

        <h2>عروض حصرية لفترة محدودة!</h2>
        <p>استخدم الكود للحصول على خصم 10% على أول طلبية</p>

        <div class="countdown">
            <div class="days">00</div>
            <div class="hours">00</div>
            <div class="minutes">00</div>
            <div class="seconds">00</div>
        </div>

        <a href="#" class="cta-btn">تسوق الآن 🛒</a>
    </div>

    <!-- قسم الشرائح المتحركة الرئيسي -->
    <section class="hero-slider-section mb-5">
        <div class="container-fluid p-0">
            <div class="slide-1 home-slider">
                @foreach ($banners as $slider)
                    <div class="single-homepage-slider" style="background-image: url('{{ url($slider->image_url) }}');">
                        <div class="container h-100">
                            <div class="row h-100 align-items-center">
                                <div class="col-lg-6 offset-lg-1">
                                    <div class="hero-text">
                                        <div class="hero-text-tablecell">
                                            <p class="subtitle text-warning fs-5 animate__animated animate__fadeInUp">
                                                {{ $slider->subtitle }}
                                            </p>
                                            <h1
                                                class="text-white fs-1 fw-bold mb-4 animate__animated animate__fadeInUp animate__delay-1s">
                                                {{ $slider->title }}
                                            </h1>
                                            <div class="hero-btns mt-4 animate__animated animate__fadeInUp animate__delay-2s">
                                                @if ($slider->button_text)
                                                    @php
        if ($slider->link_type === 'category' && $slider->category) {
            $url = route('categories.show', $slider->category->id);
        } elseif (
            $slider->link_type === 'product' &&
            $slider->product
        ) {
            $url = route('products.show', $slider->product->id);
        } elseif ($slider->link_type === 'custom') {
            $url = $slider->link_url;
        } else {
            $url = '#';
        }
                                                    @endphp
                                                    <a href="{{ $url }}"
                                                        class="btn btn-warning btn-lg me-3 px-4 py-2 rounded-pill">{{ $slider->button_text }}</a>
                                                @endif
                                                <a href="{{ route('home') }}"
                                                    class="btn btn-outline-light btn-lg px-4 py-2 rounded-pill">تواصل
                                                    معنا</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </section>

    <!-- قسم الفئات (سلايدر سحب يمين/شمال) -->
    <section class="categories-section py-5">
        <div class="container position-relative">




            <div class="section-title text-center mb-5">
                <h2 class="fw-bold">تسوق حسب الفئة</h2>
                <p class="text-muted">اكتشف منتجاتنا المميزة في مختلف الفئات</p>
            </div>

            <!-- أزرار تنقل -->
            <button class="cat-nav cat-prev" type="button" aria-label="السابق">&#10094;</button>
            <button class="cat-nav cat-next" type="button" aria-label="التالي">&#10095;</button>

            <!-- السلايدر -->
            <div id="catSlider" class="cat-slider" dir="ltr">
                @foreach ($mainCategories->take(12) as $category)
                    <div class="cat-item">
                        <div class="category-card position-relative overflow-hidden rounded-3 shadow-sm">
                            <img src="{{ asset($category->img) }}" alt="{{ $category->name }}"
                                class="img-fluid w-100 rounded-3">

                            <div class="category-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-end">
                                <div class="category-content p-3 w-100 text-white text-end" dir="rtl">
                                    <h4 class="mb-2 fw-bold">{{ $category->name }}</h4>
                                    <a href="{{ route('home', $category->id) }}" class="btn btn-light btn-sm rounded-pill">تصفح
                                        الآن</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- قسم العروض الخاصة -->
    <section class="special-offers py-5">
        <div class="container">
            <div class="section-title text-center mb-5">
                <h2 class="fw-bold">عروض خاصة</h2>
                <p class="text-muted">استفد من عروضنا المميزة لفترة محدودة</p>
            </div>

            <div class="row g-4">
                <!-- العرض الكبير -->
                <div class="col-lg-8 col-md-12">
                    <div class="special-offer-card rounded-4 overflow-hidden position-relative shadow-lg h-100">
                        <img src="{{ asset('assets/site/assets/images/mega.jpg') }}" alt="عرض خاص"
                            class="offer-img img-fluid w-100">
                        <div class="offer-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center">
                            <div class="content-inner text-white p-4 p-md-5">
                                <span class="badge bg-warning text-dark mb-2 px-3 py-2 rounded-pill">عرض محدود</span>
                                <h2 class="fw-bold mb-3 fs-3 fs-md-1">خصم يصل إلى
                                    <span class="text-warning">50%</span>
                                </h2>
                                <p class="mb-4 fs-6 fs-md-5">على مجموعة المنتجات الموسمية الجديدة</p>
                                <div class="countdown-timer d-flex flex-wrap gap-3 mb-4" data-countdown="2025-12-31"></div>
                                <a href="#" class="btn btn-light btn-lg rounded-pill px-4">تسوق الآن</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- العرض الجانبي -->
                <div class="col-lg-4 col-md-12">
                    <div class="special-offer-card rounded-4 overflow-hidden position-relative shadow-lg h-100">
                        <img src="{{ asset('assets/site/assets/images/mega.jpg') }}" alt="عرض خاص"
                            class="offer-img img-fluid w-100">
                        <div class="offer-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center">
                            <div class="content-inner text-white p-4">
                                <span class="badge bg-warning text-dark mb-2 px-3 py-2 rounded-pill">عرض حصري</span>
                                <h3 class="fw-bold mb-3 fs-4">شحن مجاني</h3>
                                <p class="mb-4 fs-6">لجميع الطلبات فوق 200 ريال</p>
                                <a href="#" class="btn btn-light rounded-pill px-4">تسوق الآن</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <!-- section start -->
    <!-- قسم العروض اليومية -->
    <section class="daily-deals py-5 bg-light">
        <div class="container">

            <!-- الهيدر -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
                <div class="d-flex align-items-center gap-2">
                    <i class="ri-flashlight-fill text-warning fs-3"></i>
                    <h2 class="fw-bold m-0">عروض اليوم</h2>
                </div>
                <div class="countdown-timer d-flex gap-2" data-countdown="2025-12-31"></div>
            </div>

            <!-- التبويبات -->
            <ul class="nav nav-pills justify-content-center mb-4 gap-2" id="productTabs" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active rounded-pill" id="all-tab" data-bs-toggle="tab"
                        data-bs-target="#all-products" type="button">الكل</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link rounded-pill" id="new-tab" data-bs-toggle="tab" data-bs-target="#new-products"
                        type="button">الجديد</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link rounded-pill" id="sale-tab" data-bs-toggle="tab" data-bs-target="#sale-products"
                        type="button">التخفيضات</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link rounded-pill" id="top-tab" data-bs-toggle="tab" data-bs-target="#top-products"
                        type="button">الأكثر مبيعاً</button>
                </li>
            </ul>

            <!-- محتوى التبويبات -->
            <div class="tab-content" id="productTabsContent">
                <!-- الكل -->
                <div class="tab-pane fade show active" id="all-products" role="tabpanel">
                    <div class="row g-3 g-sm-4">
                        @foreach ($products as $product)
                            <div class="col-xl-3 col-md-4 col-6">
                                @include('site.products.partials.product-items')
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- الجديد -->
                <div class="tab-pane fade" id="new-products" role="tabpanel">
                    <div class="row g-3 g-sm-4">
                        @foreach ($products->where('is_new', true) as $product)
                            <div class="col-xl-3 col-md-4 col-6">
                                @include('site.products.partials.product-items')
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- التخفيضات -->
                <div class="tab-pane fade" id="sale-products" role="tabpanel">
                    <div class="row g-3 g-sm-4">
                        @foreach ($products->where('discount', '>', 0) as $product)
                            <div class="col-xl-3 col-md-4 col-6">
                                @include('site.products.partials.product-items')
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- الأكثر مبيعاً -->
                <div class="tab-pane fade" id="top-products" role="tabpanel">
                    <div class="row g-3 g-sm-4">
                        @foreach ($products->where('is_top', true) as $product)
                            <div class="col-xl-3 col-md-4 col-6">
                                @include('site.products.partials.product-items')
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- الترقيم (Pagination) -->
            <div class="product-pagination" id="pagination">
                <div class="theme-paggination-block">
                    <nav>
                        <ul class="pagination">
                            {{-- الزر السابق --}}
                            <li class="page-item {{ $products->onFirstPage() ? 'disabled' : '' }}">
                                <a class="page-link" href="#!" data-page="{{ $products->currentPage() - 1 }}">
                                    <span><i class="ri-arrow-left-s-line"></i></span>
                                    <span class="sr-only">Previous</span>
                                </a>
                            </li>

                            {{-- أرقام الصفحات --}}
                            @for ($i = 1; $i <= $products->lastPage(); $i++)
                                <li class="page-item {{ $i == $products->currentPage() ? 'active' : '' }}">
                                    <a class="page-link" href="#!" data-page="{{ $i }}">{{ $i }}</a>
                                </li>
                            @endfor

                            {{-- الزر التالي --}}
                            <li class="page-item {{ !$products->hasMorePages() ? 'disabled' : '' }}">
                                <a class="page-link" href="#!" data-page="{{ $products->currentPage() + 1 }}">
                                    <span><i class="ri-arrow-right-s-line"></i></span>
                                    <span class="sr-only">Next</span>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>

        </div>
    </section>
    <!-- section End -->

    <!-- قسم العروض الخاصة الفاخر -->
    <section class="special-offers py-5" style="background: linear-gradient(135deg, #f7f7f7, #e0e0e0);">
        <div class="container">
            <div class="section-title text-center mb-5">
                <h2 class="fw-bold display-5">عروض خاصة</h2>
                <p class="text-muted fs-6 fs-md-5">استفد من عروضنا المميزة لفترة محدودة</p>
            </div>

            <div class="row g-4">
                <!-- العرض الكبير -->
                <div class="col-lg-8 col-md-12">
                    <div class="special-offer-card rounded-4 overflow-hidden position-relative shadow-lg h-100">
                        <img src="{{ asset('assets/site/assets/images/mega.jpg') }}" alt="عرض خاص"
                            class="offer-img img-fluid w-100">
                        <div
                            class="offer-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center">
                            <div class="content-inner text-white p-4 p-md-5 text-center">
                                <span class="badge bg-gradient text-dark mb-3 px-3 py-2 rounded-pill">عرض محدود</span>
                                <h2 class="fw-bold mb-3 display-6 display-md-3">خصم يصل إلى <span
                                        class="text-warning">50%</span></h2>
                                <p class="mb-4 fs-6 fs-md-5">على مجموعة المنتجات الموسمية الجديدة</p>
                                <div class="countdown-timer d-flex flex-wrap justify-content-center gap-2 gap-md-3 mb-4">
                                    <div>00</div>
                                    <div>00</div>
                                    <div>00</div>
                                    <div>00</div>
                                </div>
                                <a href="#" class="btn btn-light btn-lg rounded-pill px-5 py-2 shadow-sm btn-hover">تسوق
                                    الآن</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- العرض الجانبي -->
                <div class="col-lg-4 col-md-12">
                    <div class="special-offer-card rounded-4 overflow-hidden position-relative shadow-lg h-100">
                        <img src="{{ asset('assets/site/assets/images/mega.jpg') }}" alt="عرض خاص"
                            class="offer-img img-fluid w-100">
                        <div
                            class="offer-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center">
                            <div class="content-inner text-white p-4 p-md-5 text-center">
                                <span class="badge bg-gradient text-dark mb-3 px-3 py-2 rounded-pill">عرض حصري</span>
                                <h3 class="fw-bold mb-3 fs-4 fs-md-3">شحن مجاني</h3>
                                <p class="mb-4 fs-6 fs-md-5">لجميع الطلبات فوق 200 ريال</p>
                                <a href="#" class="btn btn-light btn-lg rounded-pill px-4 py-2 shadow-sm btn-hover">تسوق
                                    الآن</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        .special-offer-card {
            position: relative;
            overflow: hidden;
            border-radius: 1.8rem;
            transition: transform 0.4s, box-shadow 0.4s;
        }

        .special-offer-card:hover {
            transform: scale(1.03);
            box-shadow: 0 25px 45px rgba(0, 0, 0, 0.3);
        }

        .offer-overlay {
            background: linear-gradient(to top, rgba(0, 0, 0, 0.55), rgba(0, 0, 0, 0.3));
            transition: background 0.4s;
        }

        .special-offer-card:hover .offer-overlay {
            background: linear-gradient(to top, rgba(0, 0, 0, 0.45), rgba(0, 0, 0, 0.2));
        }

        .countdown-timer div {
            background: rgba(255, 255, 255, 0.15);
            color: #fff;
            font-weight: 700;
            padding: 10px 15px;
            border-radius: 12px;
            min-width: 60px;
            text-align: center;
            font-size: 1rem;
            transition: background 0.3s;
        }

        .countdown-timer div:hover {
            background: rgba(255, 193, 7, 0.85);
        }

        .btn-hover {
            transition: all 0.3s;
        }

        .btn-hover:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        @media (max-width: 767px) {
            .special-offer-card .content-inner {
                text-align: center;
            }

            .countdown-timer div {
                min-width: 45px;
                font-size: 0.85rem;
            }
        }
    </style>

    <!-- service layout -->
    <div class="container">
        <section class="service border-section small-section">
            <div class="row">
                <div class="col-md-4 service-block">
                    <div class="media">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 -117 679.99892 679">
                            <path
                                d="m12.347656 378.382812h37.390625c4.371094 37.714844 36.316407 66.164063 74.277344 66.164063 37.96875 0 69.90625-28.449219 74.28125-66.164063h241.789063c4.382812 37.714844 36.316406 66.164063 74.277343 66.164063 37.96875 0 69.902344-28.449219 74.285157-66.164063h78.890624c6.882813 0 12.460938-5.578124 12.460938-12.460937v-352.957031c0-6.882813-5.578125-12.464844-12.460938-12.464844h-432.476562c-6.875 0-12.457031 5.582031-12.457031 12.464844v69.914062h-105.570313c-4.074218.011719-7.890625 2.007813-10.21875 5.363282l-68.171875 97.582031-26.667969 37.390625-9.722656 13.835937c-1.457031 2.082031-2.2421872 4.558594-2.24999975 7.101563v121.398437c-.09765625 3.34375 1.15624975 6.589844 3.47656275 9.003907 2.320312 2.417968 5.519531 3.796874 8.867187 3.828124zm111.417969 37.386719c-27.527344 0-49.851563-22.320312-49.851563-49.847656 0-27.535156 22.324219-49.855469 49.851563-49.855469 27.535156 0 49.855469 22.320313 49.855469 49.855469 0 27.632813-22.21875 50.132813-49.855469 50.472656zm390.347656 0c-27.53125 0-49.855469-22.320312-49.855469-49.847656 0-27.535156 22.324219-49.855469 49.855469-49.855469 27.539063 0 49.855469 22.320313 49.855469 49.855469.003906 27.632813-22.21875 50.132813-49.855469 50.472656zm140.710938-390.34375v223.34375h-338.375c-6.882813 0-12.464844 5.578125-12.464844 12.460938 0 6.882812 5.582031 12.464843 12.464844 12.464843h338.375v79.761719h-66.421875c-4.382813-37.710937-36.320313-66.15625-74.289063-66.15625-37.960937 0-69.898437 28.445313-74.277343 66.15625h-192.308594v-271.324219h89.980468c6.882813 0 12.464844-5.582031 12.464844-12.464843 0-6.882813-5.582031-12.464844-12.464844-12.464844h-89.980468v-31.777344zm-531.304688 82.382813h99.703125v245.648437h-24.925781c-4.375-37.710937-36.3125-66.15625-74.28125-66.15625-37.960937 0-69.90625 28.445313-74.277344 66.15625h-24.929687v-105.316406l3.738281-5.359375h152.054687c6.882813 0 12.460938-5.574219 12.460938-12.457031v-92.226563c0-6.882812-5.578125-12.464844-12.460938-12.464844h-69.796874zm-30.160156 43h74.777344v67.296875h-122.265625zm0 0"
                                fill="#ec8951" />
                        </svg>
                        <div class="media-body">
                            <h4>ًالشحن مجانا</h4>
                            <p>شحن مجاني في جميع أنحاء اليمن</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 service-block">
                    <div class="media">
                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1"
                            id="Capa_1" x="0px" y="0px" viewBox="0 0 480 480" style="enable-background:new 0 0 480 480;"
                            xml:space="preserve" width="512px" height="512px">
                            <g>
                                <g>
                                    <g>
                                        <path
                                            d="M472,432h-24V280c-0.003-4.418-3.588-7.997-8.006-7.994c-2.607,0.002-5.05,1.274-6.546,3.41l-112,160 c-2.532,3.621-1.649,8.609,1.972,11.14c1.343,0.939,2.941,1.443,4.58,1.444h104v24c0,4.418,3.582,8,8,8s8-3.582,8-8v-24h24 c4.418,0,8-3.582,8-8S476.418,432,472,432z M432,432h-88.64L432,305.376V432z"
                                            fill="#ec8951" />
                                        <path
                                            d="M328,464h-94.712l88.056-103.688c0.2-0.238,0.387-0.486,0.56-0.744c16.566-24.518,11.048-57.713-12.56-75.552 c-28.705-20.625-68.695-14.074-89.319,14.631C212.204,309.532,207.998,322.597,208,336c0,4.418,3.582,8,8,8s8-3.582,8-8 c-0.003-26.51,21.486-48.002,47.995-48.005c10.048-0.001,19.843,3.151,28.005,9.013c16.537,12.671,20.388,36.007,8.8,53.32 l-98.896,116.496c-2.859,3.369-2.445,8.417,0.924,11.276c1.445,1.226,3.277,1.899,5.172,1.9h112c4.418,0,8-3.582,8-8 S332.418,464,328,464z"
                                            fill="#ec8951" />
                                        <path
                                            d="M216.176,424.152c0.167-4.415-3.278-8.129-7.693-8.296c-0.001,0-0.002,0-0.003,0 C104.11,411.982,20.341,328.363,16.28,224H48c4.418,0,8-3.582,8-8s-3.582-8-8-8H16.28C20.283,103.821,103.82,20.287,208,16.288 V40c0,4.418,3.582,8,8,8s8-3.582,8-8V16.288c102.754,3.974,185.686,85.34,191.616,188l-31.2-31.2 c-3.178-3.07-8.242-2.982-11.312,0.196c-2.994,3.1-2.994,8.015,0,11.116l44.656,44.656c0.841,1.018,1.925,1.807,3.152,2.296 c0.313,0.094,0.631,0.172,0.952,0.232c0.549,0.198,1.117,0.335,1.696,0.408c0.08,0,0.152,0,0.232,0c0.08,0,0.152,0,0.224,0 c0.609-0.046,1.211-0.164,1.792-0.352c0.329-0.04,0.655-0.101,0.976-0.184c1.083-0.385,2.069-1.002,2.888-1.808l45.264-45.248 c3.069-3.178,2.982-8.242-0.196-11.312c-3.1-2.994-8.015-2.994-11.116,0l-31.976,31.952 C425.933,90.37,331.38,0.281,216.568,0.112C216.368,0.104,216.2,0,216,0s-0.368,0.104-0.568,0.112 C96.582,0.275,0.275,96.582,0.112,215.432C0.112,215.632,0,215.8,0,216s0.104,0.368,0.112,0.568 c0.199,115.917,91.939,210.97,207.776,215.28h0.296C212.483,431.847,216.013,428.448,216.176,424.152z"
                                            fill="#ec8951" />
                                        <path
                                            d="M323.48,108.52c-3.124-3.123-8.188-3.123-11.312,0L226.2,194.48c-6.495-2.896-13.914-2.896-20.408,0l-40.704-40.704 c-3.178-3.069-8.243-2.981-11.312,0.197c-2.994,3.1-2.994,8.015,0,11.115l40.624,40.624c-5.704,11.94-0.648,26.244,11.293,31.947 c9.165,4.378,20.095,2.501,27.275-4.683c7.219-7.158,9.078-18.118,4.624-27.256l85.888-85.888 C326.603,116.708,326.603,111.644,323.48,108.52z M221.658,221.654c-0.001,0.001-0.001,0.001-0.002,0.002 c-3.164,3.025-8.148,3.025-11.312,0c-3.125-3.124-3.125-8.189-0.002-11.314c3.124-3.125,8.189-3.125,11.314-0.002 C224.781,213.464,224.781,218.53,221.658,221.654z"
                                            fill="#ec8951" />
                                    </g>
                                </g>
                            </g>
                        </svg>
                        <div class="media-body">
                            <h4>خدمة 24 ساعة في اليوم و7 أيام في الأسبوع</h4>
                            <p>خدمة عبر الإنترنت للعملاء الجدد</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 service-block">
                    <div class="media">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 -14 512.00001 512">
                            <path
                                d="m136.964844 308.234375c4.78125-2.757813 6.417968-8.878906 3.660156-13.660156-2.761719-4.777344-8.878906-6.417969-13.660156-3.660157-4.78125 2.761719-6.421875 8.882813-3.660156 13.660157 2.757812 4.78125 8.878906 6.421875 13.660156 3.660156zm0 0"
                                fill="#ec8951" />
                            <path
                                d="m95.984375 377.253906 50.359375 87.230469c10.867188 18.84375 35.3125 25.820313 54.644531 14.644531 19.128907-11.054687 25.703125-35.496094 14.636719-54.640625l-30-51.96875 25.980469-15c4.78125-2.765625 6.421875-8.878906 3.660156-13.660156l-13.003906-22.523437c1.550781-.300782 11.746093-2.300782 191.539062-37.570313 22.226563-1.207031 35.542969-25.515625 24.316407-44.949219l-33.234376-57.5625 21.238282-32.167968c2.085937-3.164063 2.210937-7.230469.316406-10.511719l-20-34.640625c-1.894531-3.28125-5.492188-5.203125-9.261719-4.980469l-38.472656 2.308594-36.894531-63.90625c-5.34375-9.257813-14.917969-14.863281-25.605469-14.996094-.128906-.003906-.253906-.003906-.382813-.003906-10.328124 0-19.703124 5.140625-25.257812 13.832031l-130.632812 166.414062-84.925782 49.03125c-33.402344 19.277344-44.972656 62.128907-25.621094 95.621094 17.679688 30.625 54.953126 42.671875 86.601563 30zm102.324219 57.238282c5.523437 9.554687 2.253906 21.78125-7.328125 27.316406-9.613281 5.558594-21.855469 2.144531-27.316407-7.320313l-50-86.613281 34.640626-20c57.867187 100.242188 49.074218 85.011719 50.003906 86.617188zm-22.683594-79.296876-10-17.320312 17.320312-10 10 17.320312zm196.582031-235.910156 13.820313 23.9375-12.324219 18.664063-23.820313-41.261719zm-104.917969-72.132812c2.683594-4.390625 6.941407-4.84375 8.667969-4.796875 1.707031.019531 5.960938.550781 8.527344 4.996093l116.3125 201.464844c3.789063 6.558594-.816406 14.804688-8.414063 14.992188-1.363281.03125-1.992187.277344-5.484374.929687l-123.035157-213.105469c2.582031-3.320312 2.914063-3.640624 3.425781-4.480468zm-16.734374 21.433594 115.597656 200.222656-174.460938 34.21875-53.046875-91.878906zm-223.851563 268.667968c-4.390625-7.597656-6.710937-16.222656-6.710937-24.949218 0-17.835938 9.585937-34.445313 25.011718-43.351563l77.941406-45 50 86.601563-77.941406 45.003906c-23.878906 13.78125-54.515625 5.570312-68.300781-18.304688zm0 0"
                                fill="#ec8951" />
                            <path
                                d="m105.984375 314.574219c-2.761719-4.78125-8.878906-6.421875-13.660156-3.660157l-17.320313 10c-4.773437 2.757813-10.902344 1.113282-13.660156-3.660156-2.761719-4.78125-8.878906-6.421875-13.660156-3.660156s-6.421875 8.878906-3.660156 13.660156c8.230468 14.257813 26.589843 19.285156 40.980468 10.980469l17.320313-10c4.78125-2.761719 6.421875-8.875 3.660156-13.660156zm0 0"
                                fill="#ec8951" />
                            <path
                                d="m497.136719 43.746094-55.722657 31.007812c-4.824218 2.6875-6.5625 8.777344-3.875 13.601563 2.679688 4.820312 8.765626 6.566406 13.601563 3.875l55.71875-31.007813c4.828125-2.6875 6.5625-8.777344 3.875-13.601562-2.683594-4.828125-8.773437-6.5625-13.597656-3.875zm0 0"
                                fill="#ec8951" />
                            <path
                                d="m491.292969 147.316406-38.636719-10.351562c-5.335938-1.429688-10.820312 1.734375-12.25 7.070312-1.429688 5.335938 1.738281 10.816406 7.074219 12.246094l38.640625 10.351562c5.367187 1.441407 10.824218-1.773437 12.246094-7.070312 1.429687-5.335938-1.738282-10.820312-7.074219-12.246094zm0 0"
                                fill="#ec8951" />
                            <path
                                d="m394.199219 7.414062-10.363281 38.640626c-1.429688 5.335937 1.734374 10.816406 7.070312 12.25 5.332031 1.425781 10.816406-1.730469 12.25-7.070313l10.359375-38.640625c1.429687-5.335938-1.734375-10.820312-7.070313-12.25-5.332031-1.429688-10.816406 1.734375-12.246093 7.070312zm0 0"
                                fill="#ec8951" />
                        </svg>
                        <div class="media-body">
                            <h4>عرض المهرجان</h4>
                            <p>عرض خاص جديد للمهرجان عبر الإنترنت</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!--  logo section -->
    <section class="section-b-space">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="slide-6 no-arrow">
                        @foreach ($brands as $brand)
                            <div>
                                <div class="logo-block">
                                    <img src="{{ asset($brand->logo) }}" alt="{{ $brand->name }}">
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--  logo section end-->
@endsection
{{-- سلايدر الفئات --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const scroller = document.getElementById('catSlider');
        if (!scroller) return;

        const prevBtn = document.querySelector('.cat-prev');
        const nextBtn = document.querySelector('.cat-next');

        const gap = 16;
        const getItemWidth = () => {
            const first = scroller.querySelector('.cat-item');
            return first ? first.getBoundingClientRect().width : 300;
        };
        const step = () => getItemWidth() + gap;

        // أزرار التنقل
        prevBtn?.addEventListener('click', () => {
            scroller.scrollBy({
                left: -step(),
                behavior: 'smooth'
            });
        });
        nextBtn?.addEventListener('click', () => {
            scroller.scrollBy({
                left: step(),
                behavior: 'smooth'
            });
        });

        // سحب بالماوس/اللمس
        let isDown = false,
            startX = 0,
            startScrollLeft = 0,
            pointerId = null;

        scroller.addEventListener('pointerdown', (e) => {
            isDown = true;
            pointerId = e.pointerId;
            scroller.setPointerCapture(pointerId);
            startX = e.clientX;
            startScrollLeft = scroller.scrollLeft;
            scroller.classList.add('dragging');
        });

        scroller.addEventListener('pointermove', (e) => {
            if (!isDown) return;
            const dx = e.clientX - startX;
            scroller.scrollLeft = startScrollLeft - dx;
        });

        const endDrag = () => {
            isDown = false;
            if (pointerId != null) {
                try {
                    scroller.releasePointerCapture(pointerId);
                } catch (e) { }
                pointerId = null;
            }
            scroller.classList.remove('dragging');
        };
        scroller.addEventListener('pointerup', endDrag);
        scroller.addEventListener('pointercancel', endDrag);
        scroller.addEventListener('mouseleave', endDrag);
    });
</script>

{{-- الترقيم --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {

        function loadProducts(page = 1) {
            const url = `{{ route('home') }}?page=${page}`; // رابط التحكم (Controller)

            fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then(response => response.text())
                .then(html => {
                    // استبدال المنتجات + الترقيم
                    document.getElementById('product-list').innerHTML =
                        new DOMParser().parseFromString(html, 'text/html').querySelector('#product-list')
                            .innerHTML;

                    document.getElementById('pagination').innerHTML =
                        new DOMParser().parseFromString(html, 'text/html').querySelector('#pagination')
                            .innerHTML;

                    attachPaginationEvents(); // إعادة تفعيل الأحداث بعد التحديث
                })
                .catch(error => console.error('Error:', error));
        }

        function attachPaginationEvents() {
            document.querySelectorAll('#pagination .page-link').forEach(link => {
                link.addEventListener('click', function (e) {
                    e.preventDefault();
                    const page = this.dataset.page;
                    if (page) loadProducts(page);
                });
            });
        }

        attachPaginationEvents(); // تفعيل الأحداث عند التحميل الأول
    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll("[data-countdown]").forEach(function (el) {
            const endDate = new Date(el.dataset.countdown).getTime();

            function updateTimer() {
                const now = new Date().getTime();
                const distance = endDate - now;

                if (distance <= 0) {
                    el.innerHTML = "<span class='badge bg-danger px-3 py-2'>انتهى العرض</span>";
                    return;
                }

                const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                el.innerHTML = `
                <div class="time-box"><span>${days}</span><small>يوم</small></div>
                <div class="time-box"><span>${hours}</span><small>ساعة</small></div>
                <div class="time-box"><span>${minutes}</span><small>دقيقة</small></div>
                <div class="time-box"><span>${seconds}</span><small>ثانية</small></div>
            `;
            }

            updateTimer();
            setInterval(updateTimer, 1000);
        });
    });
</script>

{{-- الترقيم --}}
<style>
    /* التبويبات */
    .nav-pills .nav-link {
        background: #f8f9fa;
        color: #333;
        border: 1px solid #ddd;
        transition: all 0.3s ease;
    }

    .nav-pills .nav-link.active {
        background: #ffc107;
        color: #000;
        font-weight: bold;
    }

    /* الكارد (product-items) */
    .product-card {
        border-radius: 12px;
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        background: #fff;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(0, 0, 0, .15);
    }

    .product-card img {
        transition: transform 0.4s ease;
    }

    .product-card:hover img {
        transform: scale(1.08);
    }

    /* تايمر العد التنازلي */
    .countdown-timer .time-box {
        background: #000;
        /* color: #fff; */
        padding: 8px 12px;
        border-radius: 8px;
        min-width: 60px;
        text-align: center;
    }

    .countdown-timer .time-box span {
        display: block;
        font-size: 1.2rem;
        font-weight: bold;
    }

    .countdown-timer .time-box small {
        font-size: 0.7rem;
        opacity: .8;
    }

    /* بطاقات العروض */
    .special-offer-card {
        position: relative;
        height: 100%;
        transition: transform .4s ease, box-shadow .4s ease;
    }

    .special-offer-card:hover {
        transform: translateY(-6px) scale(1.02);
        box-shadow: 0 20px 45px rgba(0, 0, 0, .25);
    }

    .offer-img {
        height: 100%;
        object-fit: cover;
        transition: transform .5s ease;
    }

    .special-offer-card:hover .offer-img {
        transform: scale(1.08);
    }

    /* تدرج على الصورة */
    .offer-overlay {
        background: linear-gradient(to top, rgba(0, 0, 0, .75), rgba(0, 0, 0, .1));
    }

    /* النصوص */
    .content-inner h2,
    .content-inner h3 {
        text-shadow: 0 3px 8px rgba(0, 0, 0, .5);
    }

    /* تايمر العد التنازلي */
    .countdown-timer .time-box {
        background: rgba(255, 255, 255, .15);
        backdrop-filter: blur(6px);
        padding: 10px 14px;
        border-radius: 12px;
        text-align: center;
        min-width: 65px;
    }

    .countdown-timer .time-box span {
        display: block;
        font-size: 1.25rem;
        font-weight: bold;
    }

    .countdown-timer .time-box small {
        font-size: 0.75rem;
        opacity: .8;
    }

    /* ===== Slider base ===== */
    .cat-slider {
        display: grid;
        grid-auto-flow: column;
        grid-auto-columns: clamp(220px, 28%, 340px);
        gap: 16px;
        overflow-x: auto;
        padding: 6px 4rem 6px 4rem;
        /* مساحة للأزرار */
        scroll-snap-type: x mandatory;
        scroll-padding: 1rem;
        -webkit-overflow-scrolling: touch;
        overscroll-behavior-x: contain;
        cursor: grab;
        /* إخفاء شريط التمرير */
        scrollbar-width: none;
        mask-image: linear-gradient(to right, transparent 0, black 40px, black calc(100% - 40px), transparent 100%);
    }

    .cat-slider::-webkit-scrollbar {
        display: none;
    }

    .cat-slider.dragging {
        cursor: grabbing;
    }

    .cat-item {
        scroll-snap-align: start;
    }

    /* ===== Category card ===== */
    .category-card {
        height: 260px;
        transition: transform .35s ease, box-shadow .35s ease;
        background: #f7f7f7;
    }

    .category-card:hover {
        transform: translateY(-4px) scale(1.02);
        box-shadow: 0 12px 30px rgba(0, 0, 0, .18);
    }

    .category-card img {
        height: 100%;
        object-fit: cover;
    }

    .category-overlay {
        background: linear-gradient(to top, rgba(0, 0, 0, .65), rgba(0, 0, 0, 0));
        opacity: 1;
        transition: background .3s ease;
    }

    .category-card:hover .category-overlay {
        background: linear-gradient(to top, rgba(0, 0, 0, .8), rgba(0, 0, 0, 0));
    }

    /* ===== Nav arrows ===== */
    .cat-nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        z-index: 2;
        width: 44px;
        height: 44px;
        border: none;
        border-radius: 50%;
        background: rgba(255, 255, 255, .9);
        box-shadow: 0 6px 18px rgba(0, 0, 0, .15);
        font-size: 22px;
        line-height: 44px;
        text-align: center;
        transition: transform .2s ease, box-shadow .2s ease, background .2s ease;
        color: #111;
    }

    .cat-nav:hover {
        transform: translateY(-50%) scale(1.06);
        box-shadow: 0 10px 24px rgba(0, 0, 0, .2);
        background: #fff;
    }

    .cat-prev {
        left: 8px;
    }

    .cat-next {
        right: 8px;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .category-card {
            height: 220px;
        }
    }

    @media (max-width: 576px) {
        .cat-slider {
            grid-auto-columns: 85%;
            padding: 6px 3.25rem;
        }

        .category-card {
            height: 200px;
        }
    }

    /* logo */
    /* تخصيص الحجم للـ logos */
    .logo-block img {
        /* max-width: 150px; */
        /* أقصى عرض */
        /* width: 100%; */
        /* عرض مرن */
        /* height: auto; */
        /* الحفاظ على النسب الأصلية */
        /* object-fit: contain; */
        /* الحفاظ على التناسب */
        width: 100px;
        /* تحديد عرض الصورة */
        height: 100px;
        /* تحديد ارتفاع الصورة */
        /* object-fit: cover; */
        /* جعل الصورة تغطي المساحة المحددة مع الحفاظ على التناسب */

        /* إضافة الإطار */
        border: 2px solid #333;
        /* إطار بسمك 2px ولون #333 (رمادي غامق) */
        border-radius: 8px;
        /* إضافة زوايا دائرية للإطار */
        padding: 2px;
        /* إضافة مسافة بين الصورة والإطار */
        background-color: #fff;
        /* خلفية بيضاء داخل الإطار */
    }

    /* تأثير عند التحويم على الصورة */
    .logo-block img:hover {
        border-color: #ff6347;
        /* تغيير اللون إلى أحمر فاتح عند التحويم */
        transform: scale(1);
        /* تكبير الصورة قليلًا عند التحويم */
        transition: all 0.3s ease;
        /* إضافة تأثير التحويل بشكل سلس */
    }

    /* حجم الشعارات على الأجهزة الصغيرة */
    @media (max-width: 768px) {
        .logo-block img {
            max-width: 100px;
            /* أصغر حجم على الأجهزة الصغيرة */
        }
    }

    /* حجم الشعارات على الأجهزة الكبيرة */
    @media (min-width: 769px) {
        .logo-block img {
            max-width: 150px;
            /* حجم متوسط على الأجهزة الكبيرة */
        }
    }

    /* logo end*/
</style>
{{-- جلب عناصر الفلتر --}}
<script>
    document.addEventListener("DOMContentLoaded", function () {

        const products = Array.from(document.querySelectorAll('.product-item'));

        // جلب عناصر الفلتر
        const ratingCheckboxes = Array.from(document.querySelectorAll('.rating-filter'));
        const categoryCheckboxes = Array.from(document.querySelectorAll('.category-filter'));
        const brandCheckboxes = Array.from(document.querySelectorAll('.brand-filter'));
        const colorCheckboxes = Array.from(document.querySelectorAll('.color-filter'));
        const priceRange = document.getElementById('priceRange');

        function filterProducts() {
            // تقييمات مختارة (أرقام صحيحة)
            const selectedRatings = ratingCheckboxes.filter(cb => cb.checked).map(cb => parseInt(cb.value));
            // فئات مختارة (IDs نصية)
            const selectedCategories = categoryCheckboxes.filter(cb => cb.checked).map(cb => cb.dataset.id);
            // علامات تجارية مختارة (قيم نصية)
            const selectedBrands = brandCheckboxes.filter(cb => cb.checked).map(cb => cb.value);
            // ألوان مختارة (قيم نصية)
            const selectedColors = colorCheckboxes.filter(cb => cb.checked).map(cb => cb.value);
            // سعر أقصى (رقم عشري)
            const maxPrice = priceRange ? parseFloat(priceRange.value) : Number.MAX_VALUE;

            products.forEach(product => {
                // بيانات المنتج من attributes
                const productRating = Math.floor(parseFloat(product.dataset.rating) || 0);
                const productPrice = parseFloat(product.dataset.price) || 0;
                const productCategory = product.dataset.parent || '';
                const productBrand = product.dataset.brandId || '';
                const productColorIds = product.dataset.colorIds ? product.dataset.colorIds.split(',') :
                    [];

                // شروط الفلترة:

                // 1. التقييم: إذا لا يوجد تقييم مختار، يعتبر الكل، وإلا المنتج يجب أن يكون تقييمه >= واحد من المختارين
                const ratingMatch = selectedRatings.length === 0 || selectedRatings.some(r =>
                    productRating >= r);

                // 2. السعر: المنتج يجب أن يكون سعره <= السعر المختار
                const priceMatch = productPrice <= maxPrice;

                // 3. الفئة: إذا لا يوجد فئات مختارة، نعتبر كل المنتجات، وإلا يجب أن يكون المنتج ضمن فئة مختارة
                const categoryMatch = selectedCategories.length === 0 || selectedCategories.includes(
                    productCategory);

                // 4. العلامة التجارية: إما لا يوجد علامة مختارة أو المنتج يجب أن يكون ضمنها
                const brandMatch = selectedBrands.length === 0 || selectedBrands.includes(productBrand);

                // 5. الألوان: إما لا يوجد لون مختار، أو المنتج يحتوي على واحد على الأقل من الألوان المختارة
                const colorMatch = selectedColors.length === 0 || selectedColors.some(colorId =>
                    productColorIds.includes(colorId));

                // إظهار المنتج فقط إذا تحقق كل الشروط
                if (ratingMatch && priceMatch && categoryMatch && brandMatch && colorMatch) {
                    product.style.display = 'block';
                } else {
                    product.style.display = 'none';
                }
            });
        }

        // ربط حدث التغيير لكل عناصر الفلتر
        [...ratingCheckboxes, ...categoryCheckboxes, ...brandCheckboxes, ...colorCheckboxes].forEach(cb => {
            cb.addEventListener('change', filterProducts);
        });

        if (priceRange) {
            priceRange.addEventListener('input', filterProducts);
        }

        // استدعاء أولي
        filterProducts();
    });
</script>
<style>
    .special-offer-card {
        min-height: 280px;
        /* افتراضي للموبايل */
    }

    @media (min-width: 768px) {
        .special-offer-card {
            min-height: 400px;
            /* للتابلت */
        }
    }

    @media (min-width: 992px) {
        .special-offer-card {
            min-height: 100%;
            /* للشاشات الكبيرة تملى العمود */
        }
    }

    .offer-overlay {
        background: rgba(0, 0, 0, 0.45);
        transition: background 0.3s ease;
    }

    .offer-overlay:hover {
        background: rgba(0, 0, 0, 0.6);
    }
</style>
<style>
    /* الحاوية الرئيسية */
    .top-promo-bar {
        background: linear-gradient(90deg, #FACC15, #EF4444, #EC4899);
        color: white;
        padding: 16px;
        text-align: center;
        border-bottom-left-radius: 24px;
        border-bottom-right-radius: 24px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
    }

    /* أيقونات متحركة */
    .top-promo-bar .icon-left,
    .top-promo-bar .icon-right {
        position: absolute;
        font-size: 24px;
        animation: bounce 1.5s infinite;
    }

    .top-promo-bar .icon-left {
        left: 8px;
        top: 50%;
        transform: translateY(-50%);
    }

    .top-promo-bar .icon-right {
        right: 8px;
        top: 33%;
    }

    /* نصوص */
    .top-promo-bar h2 {
        font-size: 1.2rem;
        font-weight: bold;
        margin-bottom: 4px;
    }

    .top-promo-bar p {
        font-size: 0.9rem;
    }

    /* زر Call-to-Action */
    .top-promo-bar a.cta-btn {
        background-color: white;
        color: #EF4444;
        font-weight: bold;
        padding: 8px 20px;
        border-radius: 9999px;
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
        transition: transform 0.3s, box-shadow 0.3s;
        text-decoration: none;
    }

    .top-promo-bar a.cta-btn:hover {
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.3);
    }

    /* عداد تنازلي */
    .countdown {
        display: flex;
        gap: 4px;
        justify-content: center;
        margin-top: 8px;
    }

    .countdown div {
        background: rgba(0, 0, 0, 0.3);
        padding: 4px 8px;
        border-radius: 6px;
        font-weight: bold;
    }

    /* أنيميشن bounce */
    @keyframes bounce {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-8px);
        }
    }
</style>


























































<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>عروض خاصة</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #ffc107;
            --secondary-color: #17a2b8;
            --dark-color: #333;
            --light-color: #fff;
            --gray-color: #6c757d;
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f8f9fa;
            color: #333;
            padding: 20px;
        }

        /* قسم العروض الخاصة */
        .special-offers {
            padding: 40px 0;
            background: linear-gradient(135deg, #f7f7f7 0%, #e0e0e0 100%);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }

        .section-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .section-title {
            font-weight: 800;
            font-size: 2rem;
            margin-bottom: 15px;
            color: var(--dark-color);
            position: relative;
            display: inline-block;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
            border-radius: 2px;
        }

        .section-subtitle {
            color: var(--gray-color);
            font-size: 1rem;
            max-width: 600px;
            margin: 0 auto;
        }

        .offers-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }

        .offer-card {
            flex: 1 1 65%;
            min-width: 300px;
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
            min-height: 400px;
        }

        .offer-card.secondary {
            flex: 1 1 30%;
            min-height: 400px;
        }

        .offer-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: var(--transition);
            position: absolute;
            top: 0;
            left: 0;
        }

        .offer-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.85) 0%, rgba(0, 0, 0, 0.5) 50%, rgba(0, 0, 0, 0.3) 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 25px;
            color: var(--light-color);
            transition: var(--transition);
        }

        .offer-badge {
            background: var(--primary-color);
            color: var(--dark-color);
            padding: 6px 15px;
            border-radius: 20px;
            margin-bottom: 15px;
            display: inline-block;
            font-weight: 700;
            font-size: 0.85rem;
            align-self: flex-start;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .offer-badge.secondary {
            background: var(--secondary-color);
            color: var(--light-color);
        }

        .offer-content {
            position: relative;
            z-index: 2;
        }

        .offer-content h2 {
            font-size: 1.8rem;
            margin-bottom: 12px;
            font-weight: 800;
            line-height: 1.3;
        }

        .offer-content h3 {
            font-size: 1.5rem;
            margin-bottom: 12px;
            font-weight: 700;
        }

        .highlight {
            color: var(--primary-color);
            font-weight: 800;
        }

        .offer-content p {
            margin-bottom: 20px;
            font-size: 1rem;
            line-height: 1.5;
            max-width: 100%;
        }

        .countdown-container {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .countdown-box {
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(8px);
            padding: 12px;
            border-radius: 10px;
            min-width: 60px;
            text-align: center;
            font-weight: 700;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.15);
            animation: pulse 2s infinite;
        }

        .countdown-box span {
            display: block;
            font-size: 1.5rem;
            margin-bottom: 4px;
        }

        .countdown-box small {
            font-size: 0.75rem;
            opacity: 0.9;
        }

        .offer-btn {
            background: var(--light-color);
            color: var(--dark-color);
            padding: 10px 25px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 700;
            display: inline-block;
            transition: var(--transition);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            border: none;
            cursor: pointer;
            font-size: 0.9rem;
        }

        .offer-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.25);
        }

        .offer-btn i {
            margin-left: 6px;
            transition: var(--transition);
        }

        .offer-btn:hover i {
            transform: translateX(4px);
        }

        /* تأثيرات عند التحويم */
        .offer-card:hover {
            transform: translateY(-8px);
        }

        .offer-card:hover .offer-image {
            transform: scale(1.05);
        }

        /* أنيميشن النبض */
        @keyframes pulse {
            0% {
                transform: scale(1);
                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            }

            50% {
                transform: scale(1.05);
                box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
            }

            100% {
                transform: scale(1);
                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            }
        }

        /* التكيف مع الشاشات المختلفة */
        @media (max-width: 992px) {
            .offers-container {
                flex-direction: column;
            }

            .offer-card,
            .offer-card.secondary {
                flex: 1 1 100%;
                min-height: 350px;
            }

            .offer-content h2 {
                font-size: 1.6rem;
            }

            .offer-content h3 {
                font-size: 1.4rem;
            }
        }

        @media (max-width: 768px) {
            .special-offers {
                padding: 30px 0;
            }

            .section-header {
                margin-bottom: 30px;
            }

            .section-title {
                font-size: 1.7rem;
            }

            .offer-overlay {
                padding: 20px;
                justify-content: flex-end;
            }

            .offer-content {
                text-align: center;
                width: 100%;
            }

            .offer-badge {
                align-self: center;
            }

            .countdown-container {
                justify-content: center;
            }

            .countdown-box {
                min-width: 55px;
                padding: 10px;
            }

            .countdown-box span {
                font-size: 1.3rem;
            }

            .offer-content h2 {
                font-size: 1.4rem;
            }

            .offer-content h3 {
                font-size: 1.3rem;
            }

            .offer-content p {
                font-size: 0.9rem;
                margin-bottom: 15px;
            }

            .offer-btn {
                padding: 8px 20px;
                font-size: 0.85rem;
            }
        }

        @media (max-width: 576px) {
            .section-title {
                font-size: 1.5rem;
            }

            .section-subtitle {
                font-size: 0.9rem;
            }

            .offer-card,
            .offer-card.secondary {
                min-height: 300px;
            }

            .offer-overlay {
                padding: 15px;
            }

            .countdown-box {
                min-width: 50px;
                padding: 8px;
            }

            .countdown-box span {
                font-size: 1.2rem;
            }

            .countdown-box small {
                font-size: 0.7rem;
            }

            .offer-content h2 {
                font-size: 1.3rem;
            }

            .offer-content h3 {
                font-size: 1.2rem;
            }

            .offer-content p {
                font-size: 0.85rem;
            }

            .countdown-container {
                gap: 8px;
                margin-bottom: 15px;
            }
        }

        @media (max-width: 400px) {
            .countdown-container {
                gap: 5px;
            }

            .countdown-box {
                min-width: 45px;
                padding: 6px;
            }

            .countdown-box span {
                font-size: 1.1rem;
            }

            .countdown-box small {
                font-size: 0.65rem;
            }

            .offer-btn {
                padding: 7px 18px;
                font-size: 0.8rem;
            }
        }
    </style>
</head>
<body>
    <!-- قسم العروض الخاصة -->
    <section class="special-offers">
        <div class="container">
            <!-- العنوان -->
            <div class="section-header">
                <h2 class="section-title">عروض خاصة</h2>
                <p class="section-subtitle">استفد من عروضنا المميزة لفترة محدودة</p>
            </div>

            <!-- العروض -->
            <div class="offers-container">
                <!-- العرض الكبير -->
                <div class="offer-card">
                    <img src="https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80"
                        alt="عرض خاص" class="offer-image">
                    <div class="offer-overlay">
                        <span class="offer-badge">عرض محدود</span>
                        <div class="offer-content">
                            <h2>خصم يصل إلى <span class="highlight">50%</span></h2>
                            <p>على مجموعة المنتجات الموسمية الجديدة</p>

                            <!-- عد تنازلي -->
                            <div class="countdown-container">
                                <div class="countdown-box">
                                    <span>12</span>
                                    <small>يوم</small>
                                </div>
                                <div class="countdown-box">
                                    <span>08</span>
                                    <small>ساعة</small>
                                </div>
                                <div class="countdown-box">
                                    <span>30</span>
                                    <small>دقيقة</small>
                                </div>
                                <div class="countdown-box">
                                    <span>45</span>
                                    <small>ثانية</small>
                                </div>
                            </div>

                            <a href="#" class="offer-btn">تسوق الآن <i class="fas fa-arrow-left"></i></a>
                        </div>
                    </div>
                </div>

                <!-- العرض الجانبي -->
                <div class="offer-card secondary">
                    <img src="https://images.unsplash.com/photo-1563014959-7aaa83350992?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80"
                        alt="عرض خاص" class="offer-image">
                    <div class="offer-overlay">
                        <span class="offer-badge secondary">عرض حصري</span>
                        <div class="offer-content">
                            <h3>شحن مجاني</h3>
                            <p>لجميع الطلبات فوق 200 ريال</p>
                            <a href="#" class="offer-btn">تسوق الآن <i class="fas fa-arrow-left"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        // عد تنازلي ديناميكي
        function updateCountdown() {
            // يمكن تعديل تاريخ الانتهاء حسب الحاجة
            const countdownDate = new Date();
            countdownDate.setDate(countdownDate.getDate() + 12);

            const now = new Date();
            const timeLeft = countdownDate - now;

            if (timeLeft < 0) return;

            const days = Math.floor(timeLeft / (1000 * 60 * 60 * 24));
            const hours = Math.floor((timeLeft % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((timeLeft % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((timeLeft % (1000 * 60)) / 1000);

            // تحديث القيم في العد التنازلي
            document.querySelectorAll('.countdown-box:nth-child(1) span').forEach(el => {
                el.textContent = days.toString().padStart(2, '0');
            });
            document.querySelectorAll('.countdown-box:nth-child(2) span').forEach(el => {
                el.textContent = hours.toString().padStart(2, '0');
            });
            document.querySelectorAll('.countdown-box:nth-child(3) span').forEach(el => {
                el.textContent = minutes.toString().padStart(2, '0');
            });
            document.querySelectorAll('.countdown-box:nth-child(4) span').forEach(el => {
                el.textContent = seconds.toString().padStart(2, '0');
            });
        }

        // تحديث العد التنازلي كل ثانية
        setInterval(updateCountdown, 1000);
        updateCountdown(); // التهيئة الأولية
    </script>
</body>
</html>
@extends('layouts.site')

@section('content')
    <!-- الأقسام الأخرى هنا ... -->

    <!-- قسم التقييمات -->
    <section class="section-b-space">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="title1 section-t-space text-center mb-5">
                        <h4 style="color:#555;">آراء العملاء</h4>
                        <h2 class="title-inner1" style="color:#007bff;">تقييمات عملائنا</h2>
                    </div>
                    <!-- سلايدر التقييمات -->
                    <div class="slider-wrapper">
                        <div class="review-slider">
                            @for ($i = 1; $i <= 8; $i++)
                                <div class="review-card">
                                    <!-- صورة المستخدم -->
                                    <div class="user-round">
                                        <h4>{{ chr(64 + $i) }}</h4>
                                    </div>
                                    <!-- الاسم والتاريخ -->
                                    <div class="people-name mt-3 mb-2">
                                        <a href="#!" class="name d-block mb-1">User {{ $i }}</a>
                                        <h6 class="text-content mb-2">{{ \Carbon\Carbon::now()->subDays($i)->format('Y-m-d') }}
                                        </h6>
                                        <!-- تقييم النجوم -->
                                        <div class="product-rating mb-2">
                                            @for ($j = 1; $j <= 5; $j++)
                                                <span style="color:#ffc107; font-size:1rem;">
                                                    {!! $j <= rand(3, 5) ? '★' : '☆' !!}
                                                </span>
                                            @endfor
                                        </div>
                                    </div>
                                    <!-- التعليق -->
                                    <div class="reply">
                                        <p>هذا تعليق تجريبي رقم {{ $i }} لعرض شكل المراجعات داخل السلايدر.</p>
                                    </div>
                                </div>
                            @endfor
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- قسم التقييمات -->

    <!--  logo section -->
    <section class="section-b-space">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="slide-6 no-arrow">
                        @for($i = 1; $i <= 10; $i++)
                            <div>
                                <div class="logo-block">
                                    <img src="https://upload.wikimedia.org/wikipedia/commons/2/24/Samsung_Logo.svg"
                                        alt="Brand {{ $i }}">
                                </div>
                            </div>
                        @endfor
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--  logo section end-->

    <!-- إضافة ملفات JavaScript الخارجية للوظائف -->
    <script>
        // وظائف السلايدر الرئيسي
        document.addEventListener('DOMContentLoaded', function () {
            // السلايدر الرئيسي
            const slides = document.querySelectorAll('.custom-slider .slide');
            const dots = document.querySelectorAll('.custom-slider .dot');
            const prevBtn = document.querySelector('.custom-slider .prev');
            const nextBtn = document.querySelector('.custom-slider .next');

            if (slides.length > 0) {
                let current = 0;
                let timer;

                function showSlide(index) {
                    slides.forEach((s, i) => {
                        s.style.display = i === index ? 'flex' : 'none';
                    });
                    dots.forEach((d, i) => {
                        d.classList.toggle('active', i === index);
                    });
                    current = index;
                }

                function nextSlide() {
                    let nextIndex = (current + 1) % slides.length;
                    showSlide(nextIndex);
                }

                function prevSlide() {
                    let prevIndex = (current - 1 + slides.length) % slides.length;
                    showSlide(prevIndex);
                }

                // أزرار
                if (nextBtn) {
                    nextBtn.addEventListener('click', () => {
                        nextSlide();
                        resetTimer();
                    });
                }

                if (prevBtn) {
                    prevBtn.addEventListener('click', () => {
                        prevSlide();
                        resetTimer();
                    });
                }

                // النقاط
                dots.forEach(dot => {
                    dot.addEventListener('click', () => {
                        showSlide(parseInt(dot.dataset.index));
                        resetTimer();
                    });
                });

                function resetTimer() {
                    clearInterval(timer);
                    timer = setInterval(nextSlide, 5000);
                }

                // تشغيل تلقائي
                showSlide(0);
                timer = setInterval(nextSlide, 5000);
            }

            // وظائف سلايدر الفئات
            const slider = document.querySelector('.categories-slider');
            if (slider) {
                // السحب بالماوس
                let isDown = false,
                    startX, scrollLeft;
                slider.addEventListener('mousedown', e => {
                    isDown = true;
                    slider.classList.add('active');
                    startX = e.pageX - slider.offsetLeft;
                    scrollLeft = slider.scrollLeft;
                });
                slider.addEventListener('mouseleave', () => isDown = false);
                slider.addEventListener('mouseup', () => isDown = false);
                slider.addEventListener('mousemove', e => {
                    if (!isDown) return;
                    e.preventDefault();
                    const x = e.pageX - slider.offsetLeft;
                    const walk = (x - startX) * 2; // سرعة السحب
                    slider.scrollLeft = scrollLeft - walk;
                });

                // للسحب باللمس
                let startTouchX = 0,
                    scrollStart = 0;
                slider.addEventListener('touchstart', e => {
                    startTouchX = e.touches[0].pageX;
                    scrollStart = slider.scrollLeft;
                });
                slider.addEventListener('touchmove', e => {
                    const touchX = e.touches[0].pageX;
                    slider.scrollLeft = scrollStart - (touchX - startTouchX);
                });
            }

            // وظائف سلايدر التقييمات
            const reviewSlider = document.querySelector('.review-slider');
            if (reviewSlider) {
                // السحب بالماوس
                let isReviewDown = false,
                    reviewStartX, reviewScrollLeft;
                reviewSlider.addEventListener('mousedown', e => {
                    isReviewDown = true;
                    reviewSlider.classList.add('active');
                    reviewStartX = e.pageX - reviewSlider.offsetLeft;
                    reviewScrollLeft = reviewSlider.scrollLeft;
                });
                reviewSlider.addEventListener('mouseleave', () => isReviewDown = false);
                reviewSlider.addEventListener('mouseup', () => isReviewDown = false);
                reviewSlider.addEventListener('mousemove', e => {
                    if (!isReviewDown) return;
                    e.preventDefault();
                    const x = e.pageX - reviewSlider.offsetLeft;
                    const walk = (x - reviewStartX) * 2;
                    reviewSlider.scrollLeft = reviewScrollLeft - walk;
                });

                // للسحب باللمس
                let startReviewTouchX = 0,
                    reviewScrollStart = 0;
                reviewSlider.addEventListener('touchstart', e => {
                    startReviewTouchX = e.touches[0].pageX;
                    reviewScrollStart = reviewSlider.scrollLeft;
                });
                reviewSlider.addEventListener('touchmove', e => {
                    const touchX = e.touches[0].pageX;
                    reviewSlider.scrollLeft = reviewScrollStart - (touchX - startReviewTouchX);
                });

                // الحركة التلقائية
                let currentIndex = 0;
                const slides = reviewSlider.children;
                const totalSlides = slides.length;
                let autoSlideInterval;

                function startAutoSlide() {
                    autoSlideInterval = setInterval(() => {
                        currentIndex++;
                        if (currentIndex >= totalSlides) currentIndex = 0;
                        reviewSlider.scrollTo({
                            left: slides[currentIndex].offsetLeft - reviewSlider.offsetLeft,
                            behavior: 'smooth'
                        });
                    }, 4000);
                }

                function stopAutoSlide() {
                    clearInterval(autoSlideInterval);
                }

                // بدء الحركة التلقائية
                startAutoSlide();

                // إيقاف الحركة التلقائية عند التفاعل
                reviewSlider.addEventListener('mouseenter', stopAutoSlide);
                reviewSlider.addEventListener('mouseleave', startAutoSlide);
                reviewSlider.addEventListener('touchstart', stopAutoSlide);
            }
        });
    </script>

    <style>
        /* تنسيقات سلايدر التقييمات */
        .slider-wrapper {
            overflow: hidden;
            position: relative;
            width: 100%;
            margin: 40px 0;
            padding: 10px 0;
        }

        .review-slider {
            display: flex;
            gap: 25px;
            overflow-x: auto;
            scroll-behavior: smooth;
            padding: 15px 10px;
            scrollbar-width: none;
            /* إخفاء شريط التمرير في Firefox */
            -ms-overflow-style: none;
            /* إخفاء شريط التمرير في IE وEdge */
        }

        .review-slider::-webkit-scrollbar {
            display: none;
            /* إخفاء شريط التمرير في Chrome وSafari */
        }

        .review-card {
            flex: 0 0 300px;
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            border-radius: 25px;
            padding: 30px 25px;
            text-align: center;
            box-shadow: 0 15px 35px rgba(0, 123, 255, 0.15);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 1px solid rgba(0, 123, 255, 0.1);
            position: relative;
            overflow: hidden;
        }

        .review-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(0, 123, 255, 0.1) 0%, transparent 70%);
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .review-card:hover {
            transform: translateY(-12px) scale(1.02);
            box-shadow: 0 20px 45px rgba(0, 123, 255, 0.25);
        }

        .review-card:hover::before {
            opacity: 1;
        }

        .user-round {
            width: 80px;
            height: 80px;
            margin: 0 auto;
            border-radius: 50%;
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.6rem;
            box-shadow: 0 8px 20px rgba(0, 123, 255, 0.3);
            transition: all 0.3s ease;
        }

        .review-card:hover .user-round {
            transform: scale(1.1);
            box-shadow: 0 12px 25px rgba(0, 123, 255, 0.4);
        }

        .people-name .name {
            font-size: 1.2rem;
            font-weight: 700;
            color: #333;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .people-name .name:hover {
            color: #007bff;
        }

        .people-name .text-content {
            color: #6c757d;
            font-size: 0.9rem;
        }

        .product-rating {
            margin: 15px 0;
        }

        .product-rating span {
            margin: 0 2px;
            font-size: 1.2rem;
            filter: drop-shadow(0 2px 4px rgba(255, 193, 7, 0.3));
        }

        .reply p {
            font-size: 1rem;
            color: #555;
            line-height: 1.6;
            margin: 0;
            font-style: italic;
            position: relative;
            padding: 0 10px;
        }

        .reply p::before,
        .reply p::after {
            content: '"';
            font-size: 2rem;
            color: #007bff;
            opacity: 0.3;
            position: absolute;
        }

        .reply p::before {
            top: -10px;
            left: -5px;
        }

        .reply p::after {
            bottom: -20px;
            right: -5px;
        }

        /* تصميم متجاوب */
        @media (max-width: 1200px) {
            .review-card {
                flex: 0 0 280px;
            }
        }

        @media (max-width: 992px) {
            .review-card {
                flex: 0 0 260px;
                padding: 25px 20px;
            }

            .user-round {
                width: 70px;
                height: 70px;
                font-size: 1.4rem;
            }
        }

        @media (max-width: 768px) {
            .review-slider {
                gap: 20px;
            }

            .review-card {
                flex: 0 0 220px;
                padding: 20px 15px;
            }

            .user-round {
                width: 60px;
                height: 60px;
                font-size: 1.3rem;
            }

            .people-name .name {
                font-size: 1.1rem;
            }

            .product-rating span {
                font-size: 1.1rem;
            }

            .reply p {
                font-size: 0.9rem;
            }
        }

        @media (max-width: 576px) {
            .review-slider {
                gap: 15px;
            }

            .review-card {
                flex: 0 0 200px;
                padding: 18px 12px;
                border-radius: 20px;
            }

            .user-round {
                width: 55px;
                height: 55px;
                font-size: 1.2rem;
            }

            .people-name .name {
                font-size: 1rem;
            }

            .product-rating span {
                font-size: 1rem;
            }

            .reply p {
                font-size: 0.85rem;
            }

            .reply p::before,
            .reply p::after {
                font-size: 1.5rem;
            }
        }

        @media (max-width: 400px) {
            .review-card {
                flex: 0 0 180px;
                padding: 15px 10px;
            }

            .user-round {
                width: 50px;
                height: 50px;
                font-size: 1.1rem;
            }
        }
    </style>
@endsection
