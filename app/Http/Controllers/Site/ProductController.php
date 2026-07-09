<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Color;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Brand;
use App\Models\Review;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
class ProductController extends Controller
{

    public function products($id = null)
    {
        $mainCategories = Category::whereNull('parent_id')->get();
        // الفئات الفرعية التي تحتوي على منتجات فقط
        $subCategories = Category::whereNotNull('parent_id')
            ->where('is_active', true)
            ->whereHas('products') // شرط أن تحتوي على منتجات
            ->get();
        //  العلامات التجاريه
        $brands = Brand::whereHas('products')
            ->get();
        //  الالوان
        $colors = Color::whereHas('products')->get();
        //   المراجعات (reviews) التي تم الموافقة عليها.
        $reviews = Review::where('is_approved', true)->get();
        $ratings = $reviews->pluck('rating')->unique()->sortDesc()->values();
        // جلب المنتجات مع العلاقات المطلوبة
        $products = Product::with(['brand', 'category', 'reviews', 'colors', 'images'])->paginate(9);
        $minPrice = $products->min('price') ?? 0;
        $maxPrice = $products->max('price') ?? 1000;
        $products->each(function ($product) {
            $product->average_rating = round(
                $product->reviews()->where('is_approved', true)->avg('rating'),
                1
            );

            $wishlistProductIds = [];
            $cartProductIds = [];
            if (Auth::check()) {
                $wishlistProductIds = Auth::user()->favorites()->pluck('product_id')->toArray();
                $cartProductIds = Auth::user()->cart()->pluck('product_id')->toArray();
            }
            $product->isInWishlist = in_array($product->id, $wishlistProductIds);
            $product->iscart = in_array($product->id, $cartProductIds);
        });
        return view('site.products.product', compact(
            'mainCategories',
            'subCategories',
            'brands',
            'colors',
            'products',
            'ratings',
            'minPrice',
            'maxPrice'
        ));
    }

    public function quickView($id)
    {
        $product = Product::with(['brand', 'colors', 'productImages'])->findOrFail($id);

        $images = [];

        if ($product->img) {
            $images[] = asset($product->img);
        } else {
            $images[] = asset('assets/site/assets/images/product/no-img.jpg'); // صورة افتراضية
        }


        if ($product->productImages && $product->productImages->count() > 0) {
            foreach ($product->productImages as $img) {
                $imgUrl = asset($img->image_path);
                if (!in_array($imgUrl, $images)) { // تأكد عدم التكرار
                    $images[] = $imgUrl;
                }
            }
        }

        if (empty($images)) {
            $images[] = asset('assets/site/assets/images/product/no-img.jpg');
        }


        // 🔹 التحقق من وجود المنتج في قائمة الرغبات
        if (Auth::check()) {
            $product->isInWishlist = Auth::user()
                ->favorites()
                ->where('product_id', $product->id)
                ->exists();
        } else {
            $product->isInWishlist = false;
        }

        // 🔹 التحقق من وجود المنتج في قائمة السلة

        if (Auth::check()) {
            $product->isInCart = Auth::user()
                ->cart()
                ->where('product_id', $product->id)
                ->exists();
        } else {
            $product->isInCart = false;
        }

        return response()->json([
            'id' => $product->id,
            'name' => $product->name,
            'brand' => $product->brand->name,
            'price' => $product->price,
            'old_price' => $product->old_price ?? null,
            'discount' => $product->discount ?? null,
            'description' => $product->description,
            'images' => $images,
            'rating' => $product->average_rating ?? 0,
            'colors' => $product->colors->map(fn($color) => ['code' => $color->code]),
            'isInWishlist' => $product->isInWishlist, // أضفناها
            'isInCart' => $product->isInCart,         // أضفناها
        ]);
    }
    public function productDetails($id)
    {
        // $colors = Color::all();
        $products = Product::with(['brand', 'category', 'reviews', 'colors', 'images', 'sizes'])->findOrFail($id);

        // حساب متوسط التقييمات
        $products->rating = round(
            $products->reviews()->where('is_approved', true)->avg('rating'),
            1
        );

        // إجمالي عدد التقييمات المعتمدة
        $totalReviews = $products->reviews()->where('is_approved', true)->count();

        // توزيع عدد التقييمات حسب كل نجمة
        $ratingDistribution = [];
        for ($i = 1; $i <= 5; $i++) {
            $ratingDistribution[$i] = $products->reviews()
                ->where('is_approved', true)
                ->where('rating', $i)
                ->count();
        }

        // حساب نسبة كل تقييم
        $ratingPercentages = [];
        foreach ($ratingDistribution as $star => $count) {
            $ratingPercentages[$star] = $totalReviews > 0
                ? round(($count / $totalReviews) * 100)
                : 0;
        }

        $relatedProducts = Product::where('category_id', $products->category_id, $id)
            ->where('id', '!=', $id)
            ->limit(4)
            ->get();




        // جلب جميع IDs المنتجات في المفضلة والسلة للمستخدم المسجل
        $wishlistProductIds = [];
        $cartProductIds = [];

        if (Auth::check()) {
            $wishlistProductIds = Auth::user()->favorites()->pluck('product_id')->toArray();
            $cartProductIds = Auth::user()->cart()->pluck('product_id')->toArray();
        }

        return view('site.products.partials.product_details', compact(
            'products',
            'relatedProducts',
            'ratingDistribution',
            'ratingPercentages',
            'totalReviews',    // نرسلها للواجهة
            'wishlistProductIds',    // نرسلها للواجهة
            'cartProductIds',        // نرسلها للواجهة
            // 'colors'// نرسلها للواجهة
        ));
    }
}