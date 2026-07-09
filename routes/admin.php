<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\BrandController;
use Illuminate\Support\Facades\Auth;

Route::middleware(['auth'])->prefix('admin')->group(function () {

    Route::get('/category', [CategoryController::class, 'index'])
        ->name('category.view');// عرض الأقسام الرئيسية
    Route::get('/subcategory', [CategoryController::class, 'children'])
        ->name('subcategory.view');// عرض الأقسام الفرعيه
    Route::post('/category', [CategoryController::class, 'storeCategory'])
        ->name('category.create');// إضافة قسم
    Route::put('/category/update/{category}', [CategoryController::class, 'update'])
        ->name('category.update');// تعديل قسم
    Route::delete('/category/{category}', [CategoryController::class, 'destroy'])
        ->name('category.destroy');// حذف قسم

    Route::get('/BrandView', [BrandController::class, 'BrandView'])
        ->name('BrandView');// عرض البراند الرئيسية
    Route::post('/BrandView', [BrandController::class, 'storebrand'])
        ->name('brand.create');// إضافة البراند
    Route::put('/brand/update/{brand}', [BrandController::class, 'updatebrand'])
        ->name('brand.update');// تعديل البراند
    Route::delete('/BrandView/{brand}', [BrandController::class, 'destroy'])
        ->name('brand.destroy');// حذف البراند
});