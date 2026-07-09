<div class="basic-product theme-product-1">
    <div class="overflow-hidden">
        {{-- صورة المنتج --}}
        <div class="img-wrapper position-relative">
            <div class="ribbon"><span>حصري</span></div>
            <a href="{{ route('ProductDetails', $product->id) }}" class="img-fluid">
                <img src="{{ asset($product->img) }}"
                    onerror="this.onerror=null;this.src='{{ asset('assets/site/assets/images/product/no-img.jpg') }}';"
                    class="img-fluid blur-up lazyload w-100" style="aspect-ratio: 6/7; object-fit: cover;"
                    alt="{{ $product->name }}">
            </a>

            {{-- تقييم المنتج --}}
            <div class="rating-label d-flex align-items-center gap-1 mt-1">
                @php
                    $reviews = $product->reviews->where('is_approved', true);
                    $rating = $reviews->count() ? round($reviews->avg('rating'), 1) : 0;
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

            {{-- أيقونات المفضلة والسلة والمعاينة --}}
            <div class="cart-info mt-2 d-flex gap-2">
                {{-- المفضلة --}}
                @if($product->isInWishlist)
                    <a href="#addtowishlist" class="wishlist-icon" data-bs-toggle="modal">
                        <i class="ri-heart-fill text-danger"></i>
                    </a>
                @else
                    <a class="wishlist-icon" href="/addProductToWishlist/{{ $product->id }}">
                        <i class="ri-heart-line"></i>
                    </a>
                @endif

                {{-- السلة --}}
                @if($product->iscart)
                    <a href="#addtocarts" data-bs-toggle="modal" class="text-solid" style="color: #ff6f00;">
                        <i class="ri-shopping-cart-fill"></i>
                    </a>
                @else
                    <a href="/addProductToCart/{{ $product->id }}" title="Add to cart">
                        <i class="ri-shopping-cart-line"></i>
                    </a>
                @endif

                {{-- معاينة سريعة --}}
                <a href="#!" onclick="openQuickView({{ $product->id }});" data-bs-toggle="modal"
                    data-bs-target="#quickView" title="Quick View">
                    <i class="ri-eye-line"></i>
                </a>
            </div>
        </div>

        {{-- تفاصيل المنتج --}}
        <div class="product-detail mt-2">
            <div class="brand-w-color mb-1">
                <a class="product-title d-block mb-1">
                    الوان المنتج
                </a>

                {{-- ألوان المنتج --}}
                <div class=" color-panel">
                    <ul class="d-flex gap-1 flex-wrap mb-0">
                        @foreach ($product->colors as $index => $color)
                            <li class="color-circle {{ $index > 2 ? 'extra-color d-none' : '' }}"
                                style="background-color: {{ $color->code }}; width: 20px; height: 20px; border-radius: 50%;"
                                data-product-id="{{ $product->id }}">
                            </li>
                        @endforeach
                    </ul>

                    @if ($product->colors->count() > 3)
                        <span class="ms-2 show-more-colors text-primary" style="cursor: pointer;"
                            data-product-id="{{ $product->id }}">
                            +{{ $product->colors->count() - 3 }}
                        </span>
                    @endif
                </div>
            </div>
            <a class="product-title d-block mb-1 text-right">
                {{ $product->brand->name }}
            </a>
            {{-- اسم المنتج والسعر --}}
            <h6 class="mb-1">{{ $product->name }}</h6>
            <h4 class="price">
                @if($product->discount_price)
                    <del>${{ $product->price }}</del>
                    <span class="discounted-price">
                        {{ round((($product->price - $product->discount_price) / $product->price) * 100) }}% خصم
                    </span>
                    ${{ $product->discount_price }}
                @else
                    ${{ $product->price }}
                @endif
            </h4>

            {{-- عرض العرض المحدود --}}
            @if($product->discount_price)
                <ul class="offer-panel mb-0">
                    <li><span class="offer-icon"><i class="ri-discount-percent-fill"></i></span>
                        عرض لفترة محدودة: خصم
                        {{ round((($product->price - $product->discount_price) / $product->price) * 100) }}%
                    </li>
                </ul>
            @endif
        </div>

    </div>
</div>
<style>
    .color-panel .color-circle {
        border: 1px solid #ccc;
        cursor: pointer;
        transition: transform 0.2s;
    }

    .color-panel .color-circle:hover {
        transform: scale(1.2);
    }

    .extra-color.d-none {
        display: none;
    }

    .show-more-colors {
        font-weight: 500;
        font-size: 0.875rem;
    }
</style>
