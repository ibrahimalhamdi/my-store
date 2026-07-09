@extends('layouts.site')
@section('content')
        <!-- breadcrumb start -->
        <div class="breadcrumb-section">
            <div class="container">
                <h2>تفاصيل المنتج</h2>
                <nav class="theme-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">الرئيسية</a></li>
                        <li class="breadcrumb-item">المنتجات</li>
                        <li class="breadcrumb-item active">تفاصيل المنتج</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- breadcrumb End -->
        <!-- section start -->
        <section>
            <div class="collection-wrapper">
                <div class="container">
                    <div class="row g-4">
                        <!-- صور المنتج -->
                        <div class="col-lg-4">
                            <!-- السلايدر الرئيسي للصور -->
                            <div class="product-slick">
                                <!-- الصورة الرئيسية للمنتج تأتي أولاً -->
                                <div>
                                    <img src="{{ asset($products->img) }}"
                                        onerror="this.onerror=null;this.src='{{ asset('assets/site/assets/images/product/no-img.jpg') }}';"
                                        class="img-fluid blur-up lazyload w-100" style="aspect-ratio: 6/7; object-fit: cover;"
                                        alt="{{ $products->name }}">
                                </div>

                                <!-- بقية صور المنتج -->
                                @foreach ($products->images as $image)
                                                                @php
                                    $isInWishlist = in_array($products->id, $wishlistProductIds);
                                    $isIncart = in_array($products->id, $cartProductIds);
                                                                @endphp
                                                                    <div>
                                                                        <img src="{{ asset($image->image_path) }}"
                                                                            onerror="this.onerror=null;this.src='{{ asset('assets/site/assets/images/product/no-img.jpg') }}';"
                                                                            class="img-fluid blur-up lazyload w-100"
                                                                            style="aspect-ratio: 6/7; object-fit: cover;" alt="{{ $products->name }}">
                                                                    </div>
                                @endforeach
                            </div>

                            <!-- سلايدر التنقل المصغر -->
                            <div class="row mt-2">
                                <div class="col-12">
                                    <div class="slider-nav">
                                        <!-- الصورة المصغرة الرئيسية أولاً -->
                                        <div>
                                            <img src="{{ asset($products->img) }}"
                                                onerror="this.onerror=null;this.src='{{ asset('assets/site/assets/images/product/no-img.jpg') }}';"
                                                class="img-fluid blur-up lazyload w-100"
                                                style="aspect-ratio: 6/7; object-fit: cover;" alt="{{ $products->name }}">
                                        </div>

                                        <!-- بقية الصور المصغرة -->
                                        @foreach ($products->images as $image)
                                            <div>
                                                <img src="{{ asset($image->image_path) }}"
                                                    onerror="this.onerror=null;this.src='{{ asset('assets/site/assets/images/product/no-img.jpg') }}';"
                                                    class="img-fluid blur-up lazyload w-100"
                                                    style="aspect-ratio: 6/7; object-fit: cover;" alt="{{ $image->name }}">
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- تفاصيل المنتج -->
                        <div class="col-lg-4">
                            <div class="product-page-details sticky-details mt-0">
                                <div class="trending-text ">
                                    <img src="{{ asset('assets/site/assets/images/product/trending.gif') }}" class="img-fluid"
                                        alt="">
                                    <h5>.بيع سريع! أربعة أشخاص لديهم هذا في عربات التسوق الخاصة بهم
                                </div>
                                <div class="trending-text">

                                </div>
                                <h2 class="main-title">{{ $products->name }}</h2>
                                <div class="product-rating">
                                    <div class="rating-list">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i class="ri-star{{ $i <= $products->rating ? '-fill' : '-line' }}"></i>
                                        @endfor
                                    </div>
                                    <span class="divider">|</span>
                                    <a href="#!">({{ $products->rating }}) تقييم</a>
                                </div>


                                <div class="price-text">
                                    <h3><span class="fw-normal">السعر:</span> ${{ $products->price }}</h3>
                                </div>

                                <div class="size-delivery-info flex-wrap">
                                    <a href="#return" data-bs-toggle="modal" class=""><i class="ri-truck-line"></i>
                                        التسليم والإرجاع </a>

                                    <a href="#ask-question" class="" data-bs-toggle="modal"><i
                                            class="ri-questionnaire-line"></i>
                                        اطرح سؤالا </a>

                                </div>

                                <div class="accordion accordion-flush product-accordion" id="accordionFlushExample">
                                    <div class="accordion-item">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#flush-collapseOne" aria-expanded="false"
                                                aria-controls="flush-collapseOne">
                                                وصف المنتج </button>
                                        </h2>
                                        <div id="flush-collapseOne" class="accordion-collapse collapse"
                                            data-bs-parent="#accordionFlushExample" style="">
                                            <div class="accordion-body">
                                                <p>{{ $products->description }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#flush-collapseTwo" aria-expanded="false"
                                                aria-controls="flush-collapseTwo">
                                                معلومات إضافية </button>
                                        </h2>
                                        <div id="flush-collapseTwo" class="accordion-collapse collapse"
                                            data-bs-parent="#accordionFlushExample" style="">
                                            <div class="accordion-body">
                                                <div class="bordered-box border-0 mt-0 pt-0">
                                                    <h4 class="sub-title">
                                                        معلومات المنتج</h4>
                                                    <ul class="shipping-info">
                                                        <li><span>الكمية:</span> {{ $products->quantity }} قطعة متوفرة</li>
                                                        <li><span>كود المنتج:</span> {{ $products->sku ?? '---' }}</li>
                                                        <li><span>الحالة:</span>
                                                            @if ($products->status == 1)
                                                                متوفر
                                                            @else
                                                                غير متوفر
                                                            @endif
                                                        </li>
                                                        <li><span>الألوان:</span>
                                                            {{ $products->colors->count() ?: 'ليس له الوان ' }}</li>
                                                    </ul>
                                                </div>

                                                <div class="bordered-box">
                                                    <h4 class="sub-title">
                                                        تفاصيل التسليم</h4>
                                                    <ul class="delivery-details">
                                                        <li><i class="ri-truck-line"></i>من المرجح أن يصل إليك طلبك خلال 7 أيام.
                                                        </li>

                                                        <li><i class="ri-arrow-left-right-line"></i>إرجاع المنتجات دون أي متاعب
                                                            خلال 7 أيام. </li>
                                                    </ul>
                                                </div>

                                                <div class="dashed-border-box mb-0">
                                                    <h4 class="sub-title">ضمان الخروج الآمن</h4>
                                                    <img class="img-fluid payment-img" alt=""
                                                        src="{{ asset('assets/site/assets/images/product/payments.png') }}">
                                                </div>

                                                <div class="dashed-border-box mb-0">
                                                    <h4 class="sub-title">الدفع الآمن</h4>
                                                    <img class="img-fluid payment-img" alt=""
                                                        src="{{ asset('assets/site/assets/images/product/secure_payments.png') }}">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- الوان المنتج -->
                        <div class="col-lg-4">
                            <div
                                class="product-page-details product-form-box product-right-box d-flex align-items-center flex-column my-0">
                                <h4 class="sub-title">:الألوان المتوفرة</h4>
                                <div class="variation-box size-box">
                                    <ul class="image-box image">
                                        @foreach ($products->colors as $color)
                                            <li title="{{ $color->name }}"
                                                style="background-color: {{ $color->code }};                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      border-radius: 50%; border: 1px solid #ccc;">
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                                <div class="product-buttons">
                                    <div class="d-flex align-items-center gap-3">

                                        <a href="" class="btn btn-solid buy-button ">اشتري الان
                                        </a>
                                    </div>
                                </div>

                                <div class="left-progressbar w-100">
                                    <h6>يرجى الإسراع، متبقي {{ $products->quantity }} فقط في المخزون</h6>
                                    <div role="progressbar" class="progress">
                                        <div class="progress-bar" style="width: 100%;">
                                        </div>
                                    </div>
                                </div>

                                <div class="buy-box justify-content-center gap-3">
                                    {{-- في Blade --}}
                                    @if ($isIncart)
                                        <a href="#addtocarts" data-bs-toggle="modal">
                                            <i class="ri-shopping-cart-fill text-solid"
                                                style="color: #ff6f00 !important;"></i>

                                            <span>تمت الإضافة إلى السلة</span>
                                        </a>
                                    @else
                                        <a href="/addProductToCart/{{ $products->id }}">
                                            <i class="ri-shopping-cart-line"></i>
                                            <span>أضف إلى السلة</span>
                                        </a>
                                    @endif
                                    @if ($isInWishlist)
                                        <a href="#addtowishlist" data-bs-toggle="modal" class="wishlist-btn ">
                                            <i class="ri-heart-fill text-danger"></i>
                                            <span>تمت الإضافة إلى الرغبات</span>
                                        </a>
                                    @else
                                        <a href="/addProductToWishlist/{{ $products->id }}" class="wishlist-btn">
                                            <i class="ri-heart-line"></i>
                                            <span>أضف إلى الرغبات</span>
                                        </a>
                                    @endif
                                    <a href="#share" data-bs-toggle="modal">
                                        <i class="ri-share-line"></i>
                                        <span>مشاركة</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Section ends -->
        <!-- product-tab starts -->
        <section class="tab-product m-0">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12 col-lg-12">
                        <ul class="nav nav-tabs nav-material" id="top-tab" role="tablist">
                            <li class="nav-item"><a class="nav-link active" id="top-home-tab" data-bs-toggle="tab"
                                    href="#top-home" role="tab" aria-selected="true"><i
                                        class="icofont icofont-ui-home"></i>وصف
                                    المنتج</a>
                            </li>

                            <li class="nav-item"><a class="nav-link" id="review-top-tab" data-bs-toggle="tab"
                                    href="#top-review" role="tab" aria-selected="false"><i
                                        class="icofont icofont-contacts"></i>مراجعة</a>
                            </li>
                            <li class="nav-item"><a class="nav-link" id="contact-top-tab" data-bs-toggle="tab"
                                    href="#top-contact" role="tab" aria-selected="false"><i
                                        class="icofont icofont-contacts"></i>الأسئلة والأجوبة</a>
                            </li>
                        </ul>
                        <div class="tab-content nav-material" id="top-tabContent">
                            <div class="tab-pane fade show active" id="top-home" role="tabpanel"
                                aria-labelledby="top-home-tab">
                                <div class="product-tab-description">
                                    <div class="part">
                                        <p>{{ $products->short_description }}</p>
                                        <p>{{ $products->description }}</p>
                                    </div>
                                    <div class="part">
                                        <h5 class="inner-title">القماش:</h5>
                                        <p>يُصنع الحرير الصناعي من ألياف صناعية مثل الرايون. وهو خفيف الوزن وناعم على البشرة
                                            لراحة في الصيف. يُصنع الحرير الصناعي من ألياف صناعية مثل الرايون. وهو خفيف الوزن
                                            وناعم على البشرة لراحة في الصيف.</p>
                                    </div>
                                    <div class="part">
                                        <h5 class="inner-title">المقاس والملائمة:</h5>
                                        <p>العارضة (طولها 172 سم) ترتدي مقاس صغير S</p>
                                    </div>
                                    <div class="part">
                                        <h5 class="inner-title">الخامة والعناية:</h5>
                                        <p>خامة الجزء العلوي: قطن نقي</p>
                                        <p>خامة الجزء السفلي: قطن نقي</p>
                                        <p>غسيل يدوي</p>
                                    </div>
                                </div>
                            </div>


                            <div class="tab-pane fade" id="top-review" role="tabpanel" aria-labelledby="review-top-tab">
                                <div class="single-product-tables">
                                    <div class="row g-3 w-100">
                                        <div class="col-xl-5">
                                            <div class="product-rating-box">
                                                <div class="row">
                                                    <div class="col-xl-12">
                                                        <div class="d-flex align-items-center gap-2">
                                                            <h2 class="mb-0 rating-number">({{ $products->rating }})</h2>
                                                            <div>
                                                                <span class="base-rating">
                                                                    @for ($i = 1; $i <= 5; $i++)
                                                                        <i
                                                                            class="ri-star{{ $i <= $products->rating ? '-fill' : '-line' }}"></i>
                                                                    @endfor
                                                                </span>
                                                                <h4 class="rating-count">بناءً على
                                                                    ({{ $products->reviews->count() }}) تقييمًا </h4>
                                                            </div>
                                                        </div>

                                                        <div class="review-title-2">
                                                            <h4>قم بمراجعة هذا المنتج</h4>
                                                            <p>أخبر العملاء الآخرين برأيك</p>

                                                            <ul class="product-rating-list">
                                                                @for ($i = 5; $i >= 1; $i--)
                                                                    <li>
                                                                        <div class="rating-product">
                                                                            <h5>{{ $i }}<i
                                                                                    class="ri-star-fill"></i></h5>

                                                                            <div class="progress" role="progressbar"
                                                                                aria-label="تقييم {{ $i }} نجوم"
                                                                                aria-valuenow="{{ $ratingPercentages[$i] }}"
                                                                                aria-valuemin="0" aria-valuemax="100">
                                                                                <div class="progress-bar"
                                                                                    style="width: {{ $ratingPercentages[$i] }}%">
                                                                                </div>
                                                                            </div>

                                                                            <h5 class="total">{{ $ratingDistribution[$i] }}
                                                                            </h5>
                                                                        </div>
                                                                    </li>
                                                                @endfor
                                                            </ul>

                                                            <button class="btn" data-bs-toggle="modal"
                                                                data-bs-target="#write-review" type="button">
                                                                اكتب مراجعة
                                                            </button>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-7">
                                            <div class="review-people">
                                                <ul class="review-list">
                                                    @foreach ($products->reviews as $review)
                                                        <li>
                                                            <div class="people-box">
                                                                <div>
                                                                    <div class="people-image people-text">
                                                                        <div class="user-round">
                                                                            <h4>{{ strtoupper(substr($review->user->name, 0, 1)) }}
                                                                            </h4>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="people-comment">
                                                                    <div class="people-name">
                                                                        <a href="#!"
                                                                            class="name">{{ $review->user->name }}</a>
                                                                        <h6 class="text-content">
                                                                            {{ $review->created_at->format('Y-m-d') }}
                                                                        </h6>

                                                                        <ul class="product-rating d-flex gap-1">
                                                                            @for ($i = 1; $i <= 5; $i++)
                                                                                <li class="star-rating">
                                                                                    <i
                                                                                        class="ri-star{{ $i <= $review->rating ? '-fill' : '-line' }}"></i>
                                                                                </li>
                                                                            @endfor
                                                                        </ul>
                                                                    </div>
                                                                    <div class="reply">
                                                                        <p>{{ $review->comment }}</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </li>
                                                    @endforeach

                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="top-contact" role="tabpanel" aria-labelledby="contact-top-tab">
                                <div class="post-question-box">
                                    <h4>هل لديك استفسارات حول هذا المنتج؟ <a href="#ask-question" data-bs-toggle="modal">أرسل
                                            سؤالك</a>
                                    </h4>
                                </div>
                                <div class="question-answer">
                                    <ul>
                                        <li>
                                            <div class="question-box">
                                                <h5>س1</h5>
                                                <h6 class="font-weight-bold que">هل يوفر الفستان أي حماية من أشعة الشمس (UV)؟
                                                </h6>
                                                <ul class="link-dislike-box">
                                                    <li><a href="#!"><span><i class="ri-thumb-up-fill"></i> 0</span></a>
                                                    </li>
                                                    <li><a href="#!"><span><i class="ri-thumb-down-fill"></i>
                                                                0</span></a></li>
                                                </ul>
                                            </div>
                                            <div class="answer-box">
                                                <h5>ج1</h5>
                                                <p class="ans">نعم، الفستان يوفر حماية من الأشعة فوق البنفسجية، حيث يحجب
                                                    الأشعة
                                                    الضارة ويوفر طبقة أمان إضافية من الشمس.</p>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="question-box">
                                                <h5>س2</h5>
                                                <h6 class="font-weight-bold que">هل يحتوي على جيوب، وإذا كان كذلك، كم عددها
                                                    وأين
                                                    توجد؟</h6>
                                                <ul class="link-dislike-box">
                                                    <li><a href="#!"><span><i class="ri-thumb-up-fill"></i> 0</span></a>
                                                    </li>
                                                    <li><a href="#!"><span><i class="ri-thumb-down-fill"></i>
                                                                0</span></a></li>
                                                </ul>
                                            </div>
                                            <div class="answer-box">
                                                <h5>ج2</h5>
                                                <p class="ans">نعم، يحتوي على جيبين، واحد على كل جانب من القطعة.</p>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="question-box">
                                                <h5>س3</h5>
                                                <h6 class="font-weight-bold que">هل القماش قابل للتنفس ويجف بسرعة؟</h6>
                                                <ul class="link-dislike-box">
                                                    <li><a href="#!"><span><i class="ri-thumb-up-fill"></i> 0</span></a>
                                                    </li>
                                                    <li><a href="#!"><span><i class="ri-thumb-down-fill"></i>
                                                                0</span></a></li>
                                                </ul>
                                            </div>
                                            <div class="answer-box">
                                                <h5>ج3</h5>
                                                <p class="ans">نعم، القماش يسمح بمرور الهواء بشكل ممتاز، كما أنه يجف بسرعة
                                                    لضمان
                                                    الراحة أثناء وبعد الأنشطة.</p>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- product-tab ends -->
        <!-- related products   -->
        <section class="section-b-space ratio_asos">
            <div class="container">
                <div class="row">
                    <div class="col-12 product-related">
                        <h2>منتجات ذات صله</h2>
                    </div>
                </div>

                <div class="product-5 product-m no-arrow">
                    @foreach ($relatedProducts as $relatedProduct)
                        @php
        $isInWishlist = in_array($relatedProduct->id, $wishlistProductIds);
        $isIncart = in_array($relatedProduct->id, $cartProductIds);
                        @endphp
                        <div class="basic-product theme-product-1">
                            <div class="overflow-hidden">
                                <div class="img-wrapper">
                                    <div class="ribbon"><span>حصري</span></div>
                                    <a href="{{ route('ProductDetails', $relatedProduct->id) }}" class="img-fluid">
                                        <img src="{{ $relatedProduct->img ? asset($relatedProduct->img) : asset('frontend/assets/images/product/no-img.jpg') }}"
                                            class="img-fluid blur-up lazyload w-100" alt=""
                                            style="max-width: 100%; max-height: 100%; aspect-ratio: 6 / 7; object-fit: cover;">
                                    </a>

                                    <div class="rating-label">
                                        @php
        $rating = $product->average_rating ?? 0;
                                        @endphp
                                        @for ($i = 1; $i <= 5; $i++)
                                            @if ($i <= $rating)
                                                <i class="ri-star-fill text-warning"></i>
                                            @elseif ($i - $rating < 1)
                                                <i class="ri-star-half-fill text-warning"></i>
                                            @else
                                                <i class="ri-star-line text-muted"></i>
                                            @endif
                                        @endfor
                                        <span>({{ $rating }})</span>
                                    </div>

                                    <div class="cart-info">
                                        @if ($isInWishlist)
                                            <a class="wishlist-icon" href="#addtowishlist" data-bs-toggle="modal">
                                                <i class="ri-heart-fill text-danger"></i>
                                            </a>
                                        @else
                                            <a class="wishlist-icon" href="/addProductToWishlist/{{ $relatedProduct->id }}">
                                                <i class="ri-heart-line"></i>
                                            </a>
                                        @endif

                                        @if ($isIncart)
                                            <a href="#addtocarts" data-bs-toggle="modal">
                                                <i class="ri-shopping-cart-fill" style="color: #ff6f00 !important;"></i>
                                            </a>
                                        @else
                                            <a href="/addProductToCart/{{ $relatedProduct->id }}" title="Add to cart">
                                                <i class="ri-shopping-cart-line"></i>
                                            </a>
                                        @endif

                                        <a href="#!" onclick="openQuickView({{ $relatedProduct->id }});"
                                            data-bs-toggle="modal" data-bs-target="#quickView" title="Quick View">
                                            <i class="ri-eye-line"></i>
                                        </a>
                                    </div>
                                </div>

                                <div class="product-detail">
                                    <div>
                                        <div class="brand-w-color">
                                            <a class="product-title"
                                                href="{{ route('ProductDetails', $relatedProduct->id) }}">
                                                {{ $relatedProduct->brand->name }}
                                            </a>
                                            <div class="color-panel">
                                                <ul class="d-flex gap-1 flex-wrap">
                                                    @foreach ($relatedProduct->colors as $index => $color)
                                                        <li class="color-circle {{ $index > 2 ? 'extra-color d-none' : '' }}"
                                                            style="background-color: {{ $color->code }}; width: 20px; height: 20px; border-radius: 50%;"
                                                            data-product-id="{{ $relatedProduct->id }}">
                                                        </li>
                                                    @endforeach
                                                </ul>
                                                @if ($relatedProduct->colors->count() > 3)
                                                    <span class="ms-2 show-more-colors text-primary" style="cursor: pointer;"
                                                        data-product-id="{{ $relatedProduct->id }}">
                                                        +{{ $relatedProduct->colors->count() - 3 }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                        <h6>{{ $relatedProduct->name }}</h6>
                                        <h4 class="price">{{ $relatedProduct->price }}<del> $3.00 </del><span
                                                class="discounted-price">
                                                7% Off
                                            </span>
                                        </h4>
                                    </div>
                                    <ul class="offer-panel">
                                        <li><span class="offer-icon"><i class="ri-discount-percent-fill"></i></span>
                                            عرض لفترة محدودة: خصم %5</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        <!-- related products -->

    {{-- popup --}}
        <!-- sticky cart bottom start -->
        @include('frontend.layouts.popup.product_details.sticky-cart')
        <!-- sticky cart bottom end -->
        {{-- popup --}}
        <!-- مودال التقييم -->
        @include('frontend.layouts.popup.product_details.write-review')
        <!-- مودال التقييم -->
        <!-- مودال الاسئله -->
        @include('frontend.layouts.popup.product_details.ask-question')
        <!-- مودال الاسئله -->
        <!-- مودال التسليم والإرجاع -->
        @include('frontend.layouts.popup.product_details.return-delivery')
        <!-- مودال التسليم والإرجاع -->
        <!-- recently purchase product -->
        @include('frontend.layouts.popup.product_details.recently-purchase')
        <!-- Add to cart modal popup start-->
        @include('frontend.layouts.popup.product_details.Add-to-cart')
        <!-- Add to cart modal popup end-->

        <!-- compare button start -->
        <div class="compare-btn-box" id="compareDiv">
            <a href="compare.html" class="btn solid-btn compare-btn">
                compare (01)
            </a>
        </div>
        <!-- compare button end -->


        <!-- added to cart notification -->
        {{-- <div class="added-notification">
                <img src="frontend/assets/images/fashion/pro/1.jpg" class="img-fluid" alt="">
                <h3>اضف للسلة</h3>
            </div> --}}
        <!-- added to cart notification -->
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('.quantity-left-minus').forEach(button => {
            button.addEventListener('click', function() {
                let input = this.nextElementSibling;
                let value = parseInt(input.value);
                if (value > 1) input.value = value - 1;
            });
        });

        document.querySelectorAll('.quantity-right-plus').forEach(button => {
            button.addEventListener('click', function() {
                let input = this.previousElementSibling;
                input.value = parseInt(input.value) + 1;
            });
        });
    </script>

    <script>
        function addtocart(url) {
            fetch(url)
                .then(response => response.json())
                .then(data => {
                    // التحقق إذا تمت الإضافة بنجاح
                    if (data.success) {
                        // فتح المودال
                        var myModal = new bootstrap.Modal(document.getElementById('addtocart'));
                        myModal.show();
                    } else {
                        alert("حدث خطأ أثناء إضافة المنتج للسلة");
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert("تعذر الاتصال بالخادم");
                });
        }
    </script>
@endpush
