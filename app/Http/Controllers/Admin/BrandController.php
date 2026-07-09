<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Brand;
use Illuminate\Support\Facades\Storage;
class BrandController extends Controller
{
    public function BrandView(Request $request, $id = null)
    {
        $brands = Brand::all();
        return view('admin.brands.brand-view', compact('brands'));
    }

    public function storebrand(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'logo' => 'nullable|image|mimes:jpg,png,jpeg,webp|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('logo')) {
            $imagePath = $request->file('logo')->store('brands', 'public');
        }

        Brand::create([
            'name' => $request->name,
            'logo' => $imagePath,
        ]);

        $message = 'تمت الاضافة  بنجاح ✅';

        return back()->with('success', $message);
    }

    // تعديل القسم
    public function updatebrand(Request $request, Brand $brand)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'logo' => 'nullable|image|mimes:jpg,png,jpeg,webp|max:2048',
        ]);

        // تحديث الصورة إذا تم رفعها
        if ($request->hasFile('logo')) {
            if ($brand->logo) {
                Storage::file('public')->delete($brand->logo);
            }
            $brand->logo = $request->file('logo')->store('Brands', 'public');
        }

        // تحديث باقي الحقول
        $brand->name = $request->name;
        $brand->save();

        return redirect()->back()->with('success', 'تم التعديل  بنجاح ✅');
    }

    public function destroy($id)
    {
        $brand = Brand::findOrFail($id);

        // حذف الصورة إذا وجدت
        if ($brand->image) {
            Storage::file('public')->delete($brand->image);
        }

        $brand->delete();

        return redirect()->back()->with('success', 'تم الحذف بنجاح');
    }
}