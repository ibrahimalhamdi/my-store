<!-- Add Category Modal (Main or Subcategory) -->
<div class="modal fade" id="addbrandModal" tabindex="-1" aria-labelledby="addCategoryLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold" id="addCategoryLabel">إضافة قسم</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="إغلاق"></button>
            </div>

            <form action="{{ route('brand.create') }}" method="POST" enctype="multipart/form-data"
                class="needs-validation" novalidate>
                @csrf
                <div class="modal-body">
                    <div class="row g-3">

                        <!-- الاسم -->
                        <div class="col-md-6">
                            <label for="name" class="form-label">اسم البراند :</label>
                            <input type="text" name="name" id="name" class="form-control" required>
                            <div class="invalid-feedback">الرجاء إدخال اسم البراند.</div>
                        </div>

                        <!-- الصورة -->
                        <div class="col-md-12">
                            <label for="image" class="form-label">صورة البراند :</label>
                            <input type="file" name="logo" id="logo" class="form-control" accept="image/*">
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