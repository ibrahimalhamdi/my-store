<!-- Add Category Modal (Main or Subcategory) -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold" id="addCategoryLabel">إضافة قسم</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="إغلاق"></button>
            </div>

            <form action="{{ route('category.create') }}" method="POST" enctype="multipart/form-data"
                class="needs-validation" novalidate>
                @csrf
                <div class="modal-body">
                    <div class="row g-3">

                        <!-- الاسم -->
                        <div class="col-md-6">
                            <label for="name" class="form-label">اسم القسم :</label>
                            <input type="text" name="name" id="name" class="form-control" required>
                            <div class="invalid-feedback">الرجاء إدخال اسم القسم.</div>
                        </div>

                        <!-- الوصف -->
                        <div class="col-md-6">
                            <label for="description" class="form-label">الوصف :</label>
                            <input type="text" name="description" id="description" class="form-control">
                        </div>

                        <!-- اختيار القسم الرئيسي للقسم الفرعي -->
                        <div class="col-md-6">
                            <label for="parent_id" class="form-label">تابع لقسم رئيسي (اختياري):</label>
                            <select name="parent_id" id="parent_id" class="form-select">
                                <option value="">قسم رئيسي</option>
                                @foreach($mainCategories as $main)
                                    <option value="{{ $main->id }}">{{ $main->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- الصورة -->
                        <div class="col-md-12">
                            <label for="image" class="form-label">صورة القسم :</label>
                            <input type="file" name="image" id="image" class="form-control" accept="image/*">
                        </div>

                        <!-- التفعيل -->
                        <div class="col-md-12 mt-2">
                            <div class="form-check">
                                <input type="checkbox" name="is_active" value="1" id="is_active"
                                    class="form-check-input" checked>
                                <label for="is_active" class="form-check-label">تفعيل القسم</label>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">
                        <i class="fa fa-save me-1"></i> حفظ
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                </div>
            </form>
        </div>
    </div>
</div>