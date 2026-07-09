<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;
class CategoryController extends Controller
{
    public function index()
    {
        $mainCategories = Category::whereNull('parent_id')->get(); // الأقسام الرئيسية فقط
        return view('admin.categories.category-view', compact('mainCategories'));
    }
    public function children()
    {
        $mainCategories = Category::whereNull('parent_id')->get(); // الأقسام الرئيسية فقط
        $subCategories = Category::whereNotNull('parent_id')->get(); // جلب كل الأقسام الفرعية
        return view('admin.categories.children-view', compact('subCategories', 'mainCategories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,png,jpeg,webp|max:2048',
            'parent_id' => 'nullable|exists:categories,id', // اختياري للقسم الرئيسي
            'is_active' => 'nullable|boolean',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('categories', 'public');
        }

        Category::create([
            'name' => $request->name,
            'description' => $request->description,
            'image' => $imagePath,
            'parent_id' => $request->parent_id ?? null, // إذا لم يُرسل parent_id يصبح رئيسيًا
            'is_active' => $request->input('is_active') ? 1 : 0,
        ]);

        $message = $request->parent_id ? 'تمت إضافة القسم الفرعي بنجاح ✅' : 'تمت إضافة القسم الرئيسي بنجاح ✅';

        return back()->with('success', $message);
    }
    // تعديل القسم
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'parent_id' => 'nullable|exists:categories,id', // مهم لتعديل القسم الرئيسي
            'is_active' => 'nullable',
        ]);

        // تحديث الصورة إذا تم رفعها
        if ($request->hasFile('image')) {
            if ($category->image) {
                Storage::file('public')->delete($category->image);
            }
            $category->image = $request->file('image')->store('categories', 'public');
        }

        // تحديث باقي الحقول
        $category->name = $request->name;
        $category->description = $request->description;
        $category->parent_id = $request->parent_id; // تحديث القسم الرئيسي
        $category->is_active = $request->input('is_active') ? 1 : 0;

        $category->save();

        return redirect()->back()->with('success', 'تم تعديل القسم بنجاح ✅');
    }
    // حذف القسم (اختياري)
    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        // حذف الصورة إذا وجدت
        if ($category->image) {
            Storage::file('public')->delete($category->image);
        }

        $category->delete();

        return redirect()->back()->with('success', 'تم حذف القسم بنجاح');
    }

}