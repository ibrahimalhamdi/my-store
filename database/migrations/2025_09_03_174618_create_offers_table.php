<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('offers', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // عنوان العرض
            $table->enum('discount_type', ['percentage', 'fixed']); // نوع الخصم
            $table->decimal('discount_value', 8, 2); // قيمة الخصم
            $table->dateTime('start_date'); // بداية العرض
            $table->dateTime('end_date');   // نهاية العرض
            $table->boolean('status')->default(true); // حالة العرض
            $table->foreignId('product_id')->constrained()->onDelete('cascade'); // المنتج المرتبط
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offers');
    }
};
