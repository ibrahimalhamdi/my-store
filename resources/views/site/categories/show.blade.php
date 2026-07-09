@extends('layouts.site')

@section('content')
    <div class="container py-5">
        <!-- عنوان القسم -->
        <h1 class="mb-4">{{ $category->name }}</h1>

        <!-- عرض المنتجات -->
        @if($category->products->count())
            <div class="row">
                @foreach($category->products as $product)
                    <div class="col-md-3 mb-4">
                        <div class="card h-100">
                            <!-- صورة المنتج -->
                            <img src="{{ $product->img ?? 'https://via.placeholder.com/300' }}" class="card-img-top"
                                alt="{{ $product->name }}">
                            <div class="card-body">
                                <h5 class="card-title">{{ $product->name }}</h5>
                                <p class="card-text text-muted">${{ $product->price }}</p>
                                <a href="{{ route('products', $product->slug) }}" class="btn btn-primary btn-sm">
                                    عرض المنتج
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-muted">لا توجد منتجات في هذا القسم حالياً.</p>
        @endif
    </div>
@endsection
