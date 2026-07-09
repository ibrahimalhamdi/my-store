@extends('layouts.site')

@section('content')
    <!-- قسم الشرائح المتحركة الرئيسي -->
    <section class="category-slider-section">
        <div class="container">
            <div class="custom-slider">
                @foreach ($banners as $slider)
                    @php
    if ($slider->link_type === 'category' && $slider->category) {
        $url = route('categories.show', $slider->category->id);
    } elseif ($slider->link_type === 'product' && $slider->product) {
        $url = route('products.show', $slider->product->id);
    } elseif ($slider->link_type === 'custom') {
        $url = $slider->link_url;
    } else {
        $url = '#';
    }
                    @endphp

                    <div class="slide" style="background-image: url('{{ url($slider->image_url) }}');">
                        <div class="slide-content">
                            <p class="subtitle">{{ $slider->subtitle }}</p>
                            <h1 class="title text-light">{{ $slider->title }}</h1>
                            <div class="buttons">
                                @if ($slider->button_text)
                                    <a href="{{ $url }}" class="btn btn-warning">{{ $slider->button_text }}</a>
                                @endif
                                <a href="{{ route('home') }}" class="btn btn-outline-success">تواصل معنا</a>
                            </div>
                        </div>
                    </div>
                @endforeach

                <!-- أزرار التنقل -->
                <button class="prev">&#10094;</button>
                <button class="next">&#10095;</button>

                <!-- النقاط -->
                <div class="dots">
                    @foreach ($banners as $index => $slider)
                        <span class="dot" data-index="{{ $index }}"></span>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    <!-- قسم الشرائح المتحركة الرئيسي -->
    <!-- قسم الفئات (سلايدر سحب يمين/شمال) -->
    <section class="categories-section py-5">
        <div class="container text-center">
            <!-- Paragraph-->
            <div class="title1 section-t-space">
                <h4> أحدث الإصدارات </h4>
                <h2 class="title-inner1"> تسوق حسب الفئة</h2>
            </div>
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 offset-lg-3">
                        <div class="product-para">
                            <p class="text-center"> هل تبحث عن أحدث صيحات الملابس والأحذية والإكسسوارات؟ أهلاً بكِ في
                                مجموعتنا
                                "اكتشف منتجاتنا المميزة في مختلف الفئات "، التي تجمع أحدث التصاميم من جميع الفئات التجارية
                                المفضلة.</p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Paragraph end -->
            <!-- سلايدر الفئات -->
            <div class="categories-slider">
                @foreach ($subCategories as $category)
                    <div class="category-item">
                        <div class="category-card">
                            <img src="{{ asset($category->img) }}" alt="{{ $category->name }}">
                            <div class="category-overlay">
                                <div class="category-content">
                                    <h4>{{ $category->name }}</h4>
                                    <h4>{{ $category->description }}</h4>
                                    <a href="{{ route('products', $category->id) }}"
                                        class="btn btn-light btn-sm rounded-pill">تصفح
                                        الآن</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <!-- قسم الفئات (سلايدر سحب يمين/شمال) -->
    <!-- قسم العروض الخاصة -->
    <section class="special-offers">
        <div class="container">
            <!-- Paragraph-->
            <div class="title1 section-t-space">
                <h4> عروض خاصة </h4>
                <h2 class="title-inner1"> استفد من عروضنا المميزة لفترة محدودة</h2>
            </div>
            <!-- Paragraph end -->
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
    <!-- قسم العروض الخاصة -->
    <!-- قسم العروض اليومية -->
    <section class="daily-deals py-5">
        <div class="container">
            <!-- الهيدر -->
            <div class="title1 section-t-space">
                <h4><i class="ri-flashlight-fill text-warning" style="font-size:1.5rem;"></i> عروض اليوم </h4>
                <h2 class="title-inner1"> استفد من عروضنا المميزة لفترة محدودة </h2>
                <div
                    style="display:flex; flex-direction:column; flex-wrap:wrap; justify-content:space-between; align-items:center; margin-bottom:20px;">
                    <div class="countdown-timer" data-countdown="2025-12-31"
                        style="display:flex; gap:5px; margin-top:10px;">
                    </div>
                </div>
            </div>
            <!-- سلايدر المنتجات -->
            <div style="overflow:hidden; position:relative;">
                <div class="products-slider"
                    style="display:flex; gap:15px; overflow-x:auto; scroll-behavior:smooth; -webkit-overflow-scrolling:touch;">
                    @foreach ($products as $product)
                        <div style="flex:0 0 calc(25% - 11.25px);">
                            @include('site.products.partials.product-items')
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    <!-- قسم العروض اليومية -->
    <!-- قسم المنتجات  -->
    <section class="daily-deals py-5">
        <div class="container">
            <!-- العنوان -->
            <div class="title1 section-t-space">
                <h4> توصيات لك </h4>
                <h2 class="title-inner1"> تسوق الآن أحدث الإصدارات وتمتع بتخفيضات استثنائية على أحدث المنتجات </h2>
            </div>
            <!-- التبويبات -->
            <div class="tabs-container" role="tablist" aria-label="Product categories">
                <button class="tab-btn active" role="tab" aria-selected="true" data-bs-toggle="tab"
                    data-bs-target="#all-products">الكل</button>
                <button class="tab-btn" role="tab" aria-selected="false" data-bs-toggle="tab"
                    data-bs-target="#new-products">الجديد</button>
                <button class="tab-btn" role="tab" aria-selected="false" data-bs-toggle="tab"
                    data-bs-target="#sale-products">التخفيضات</button>
                <button class="tab-btn" role="tab" aria-selected="false" data-bs-toggle="tab"
                    data-bs-target="#top-products">الأكثر مبيعاً</button>
            </div>
            <!-- محتوى التبويبات -->
            <div class="tab-content" id="productTabsContent">
                <!-- الكل -->
                <div class="tab-pane fade show active" id="all-products" role="tabpanel">
                    <div class="row g-3 g-sm-4" id="product-list">
                        @foreach ($products as $product)
                            <div class="col-xl-3 col-md-4 col-6">
                                @include('site.products.partials.product-items', ['product' => $product])
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- الجديد -->
                <div class="tab-pane fade" id="new-products" role="tabpanel">
                    <div class="row g-3 g-sm-4" id="product-list">
                        @foreach ($newProducts as $product)
                            <div class="col-xl-3 col-md-4 col-6">
                                @include('site.products.partials.product-items', ['product' => $product])
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- التخفيضات -->
                <div class="tab-pane fade" id="sale-products" role="tabpanel">
                    <div class="row g-3 g-sm-4" id="product-list">
                        @foreach ($saleProducts as $product)
                            <div class="col-xl-3 col-md-4 col-6">
                                @include('site.products.partials.product-items', ['product' => $product])
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- الأكثر مبيعاً -->
                <div class="tab-pane fade" id="top-products" role="tabpanel">
                    <div class="row g-3 g-sm-4" id="product-list">
                        @foreach ($topProducts as $product)
                            <div class="col-xl-3 col-md-4 col-6">
                                @include('site.products.partials.product-items', ['product' => $product])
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
    <!-- قسم المنتجات  -->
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
{{-- الترقيم --}}
<style>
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
<!-- قسم الشرائح المتحركة الرئيسي -->
<style>
    .custom-slider {
        position: relative;
        overflow: hidden;
    }

    .slide {
        min-height: 60vh;
        background-size: cover;
        background-position: center;
        display: none;
        align-items: center;
        justify-content: center;
        position: relative;
    }

    .slide-content {
        background: rgba(0, 0, 0, 0.4);
        padding: 20px;
        border-radius: 12px;
        max-width: 600px;
        color: #fff;
    }

    .slide .subtitle {
        font-size: 1rem;
        color: #ffc107;
    }

    .slide .title {
        font-size: 2rem;
        font-weight: bold;
        margin: 10px 0;
    }

    .slide .buttons .btn {
        margin-right: 10px;
    }

    /* أزرار التنقل */
    .prev,
    .next {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(255, 255, 255, 0.7);
        border: none;
        font-size: 2rem;
        padding: 8px 12px;
        cursor: pointer;
        border-radius: 50%;
    }

    .prev {
        left: 10px;
    }

    .next {
        right: 10px;
    }

    /* النقاط */
    .dots {
        text-align: center;
        position: absolute;
        bottom: 15px;
        width: 100%;
    }

    .dot {
        height: 12px;
        width: 12px;
        margin: 0 4px;
        background-color: #fff;
        border-radius: 50%;
        display: inline-block;
        cursor: pointer;
        opacity: 0.7;
    }

    .dot.active {
        background-color: #ffc107;
        opacity: 1;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .slide-content {
            max-width: 90%;
        }

        .slide .title {
            font-size: 1.5rem;
        }
    }
</style>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const slides = document.querySelectorAll('.custom-slider .slide');
        const dots = document.querySelectorAll('.custom-slider .dot');
        const prevBtn = document.querySelector('.custom-slider .prev');
        const nextBtn = document.querySelector('.custom-slider .next');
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
        nextBtn.addEventListener('click', () => {
            nextSlide();
            resetTimer();
        });
        prevBtn.addEventListener('click', () => {
            prevSlide();
            resetTimer();
        });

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
    });
</script>
<!-- قسم الشرائح المتحركة الرئيسي -->
<!-- قسم الفئات (سلايدر سحب يمين/شمال) -->
<!-- CSS -->
<style>
    /* السلايدر */
    .categories-slider {
        display: flex;
        gap: 20px;
        overflow-x: auto;
        scroll-behavior: smooth;
        padding-bottom: 10px;
        cursor: grab;
    }

    .categories-slider::-webkit-scrollbar {
        display: none;
    }

    /* كل كارد */
    .category-item {
        flex: 0 0 calc(33.333% - 13.33px);
    }

    .category-card {
        position: relative;
        overflow: hidden;
        border-radius: 15px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .category-card img {
        width: 100%;
        height: 250px;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .category-card:hover img {
        transform: scale(1.08);
    }

    .category-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
    }

    /* النصوص */
    .category-overlay {
        position: absolute;
        bottom: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to top, rgba(0, 0, 0, 0.6), transparent);
        display: flex;
        align-items: flex-end;
        justify-content: center;
        padding: 20px;
    }

    .category-content {
        text-align: center;
        color: #fff;
        opacity: 0;
        transform: translateY(20px);
        transition: all 0.3s ease;
    }

    .category-card:hover .category-content {
        opacity: 1;
        transform: translateY(0);
    }

    .category-content h4 {
        margin-bottom: 10px;
        font-size: 1.2rem;
        font-weight: bold;
    }

    .category-content a {
        text-decoration: none;
        font-weight: 600;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .category-item {
            flex: 0 0 calc(50% - 10px);
        }
    }

    @media (max-width: 576px) {
        .category-item {
            flex: 0 0 100%;
        }
    }
</style>
<!-- JS للسحب والأزرار -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const slider = document.querySelector('.categories-slider');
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
    });
</script>
<!-- قسم الفئات (سلايدر سحب يمين/شمال) -->
<!-- قسم العروض الخاصة -->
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

    /* قسم العروض الخاصة */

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
        color: #17a2b8;
    }

    .offer-content h3 {
        font-size: 1.5rem;
        margin-bottom: 12px;
        font-weight: 700;
        color: #ffc107;
    }

    .highlight {
        color: var(--primary-color);
        font-weight: 800;
        color: #17a2b8;
    }

    .offer-content p {
        margin-bottom: 20px;
        font-size: 1rem;
        line-height: 1.5;
        max-width: 100%;
        color: #ffc107;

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
        color: #ffc107;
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
<!-- قسم العروض الخاصة -->
<!-- قسم المنتجات اليومية -->
<style>
    .tabs-container {
        display: flex;
        justify-content: center;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }

    .tab-btn {
        padding: 8px 18px;
        border-radius: 999px;
        border: 1px solid rgba(0, 0, 0, 0.08);
        background: transparent;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.2s ease;
    }

    .tab-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
    }

    .tab-btn.active,
    .tab-btn[aria-selected="true"] {
        background: linear-gradient(90deg, #ffb703, #ff8a00);
        color: #111;
        border-color: transparent;
        box-shadow: 0 8px 22px rgba(255, 167, 38, 0.18);
    }

    @media (max-width: 720px) {
        .tab-btn {
            padding: 6px 12px;
            font-size: 0.9rem;
        }
    }
</style>
<!-- قسم المنتجات اليومية -->
{{-- JavaScript للعداد التنازلي --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const countdownElements = document.querySelectorAll('.countdown');
        countdownElements.forEach(el => {
            const endDate = new Date(el.dataset.end).getTime();
            const interval = setInterval(() => {
                const now = new Date().getTime();
                const distance = endDate - now;
                if (distance <= 0) {
                    el.innerHTML = "انتهى العرض!";
                    clearInterval(interval);
                    return;
                }
                const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);
                el.innerHTML = `ينتهي بعد: ${days}ي ${hours}س ${minutes}د ${seconds}ث`;
            }, 1000);
        });
    });
</script>
