<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;


class HomeController extends Controller
{

    public function home(Request $request, $id = null)
    {
        $banners = Banner::where('is_active', true)->get();
        $subCategories = Category::whereNotNull('parent_id')
            ->where('is_active', true)
            // ->whereHas('products') // شرط أن تحتوي على منتجات
            ->get();
        //  العلامات التجاريه
        $brands = Brand::whereHas('products')
            ->get();
        $products = Product::with(['brand', 'category', 'reviews', 'colors', 'images'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $products->each(function ($product) {

            $wishlistProductIds = [];
            $cartProductIds = [];

            if (Auth::check()) {
                $wishlistProductIds = Auth::user()->favorites()->pluck('product_id')->toArray();
                $cartProductIds = Auth::user()->cart()->pluck('product_id')->toArray();
            }
            $product->isInWishlist = in_array($product->id, $wishlistProductIds);
            $product->iscart = in_array($product->id, $cartProductIds);
        });

        // الجديد
        $newProducts = Product::orderBy('created_at', 'desc')->take(12)->get();

        // التخفيضات
        $saleProducts = Product::whereNotNull('discount_price')
            ->where('discount_price', '<', 'price')
            ->take(12)
            ->get();

        // الأكثر مبيعاً (إلى أن تضيف جدول المبيعات)
        $topProducts = Product::inRandomOrder()->take(12)->get();
        return view('site.home', compact(
            'banners',
            'subCategories',
            'brands',
            'products',
            'newProducts',
            'saleProducts',
            'topProducts',
        ));
    }



}
