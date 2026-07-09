<?php

namespace App\Http\Controllers;

use App\Models\Offer;
use App\Models\Product;
use Illuminate\Http\Request;

class OfferController extends Controller
{
    public function index()
    {
        $offers = Offer::with('product')->latest()->paginate(10);
        return view('offers.index', compact('offers'));
    }

    public function create()
    {
        $products = Product::all();
        return view('offers.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:1',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'product_id' => 'required|exists:products,id',
        ]);

        Offer::create($request->all());

        return redirect()->route('offers.index')->with('success', 'تمت إضافة العرض بنجاح');
    }

    public function edit(Offer $offer)
    {
        $products = Product::all();
        return view('offers.edit', compact('offer', 'products'));
    }

    public function update(Request $request, Offer $offer)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:1',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'product_id' => 'required|exists:products,id',
        ]);

        $offer->update($request->all());

        return redirect()->route('offers.index')->with('success', 'تم تعديل العرض بنجاح');
    }

    public function destroy(Offer $offer)
    {
        $offer->delete();
        return redirect()->route('offers.index')->with('success', 'تم حذف العرض بنجاح');
    }
}