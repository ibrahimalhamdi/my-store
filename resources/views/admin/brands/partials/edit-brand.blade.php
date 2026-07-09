<!-- Add Category Modal (Main or Subcategory) -->
<div class="modal fade" id="editbrandModal-{{ $brand->id }}" tabindex="-1" aria-labelledby="addCategoryLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold" id="addCategoryLabel">إضافة قسم</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="إغلاق"></button>
            </div>

            <form action="{{ route('brand.update', $brand->id) }}" method="POST" enctype="multipart/form-data"
                class="needs-validation" novalidate>
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row g-3">

                        <!-- الاسم -->
                        <div class="col-md-6">
                            <label for="edit_name_{{ $brand->id }}" class="form-label">اسم البراند :</label>
                            <input type="text" name="name" id="edit_name_{{ $brand->id }}" class="form-control"
                                value="{{ $brand->name }}" required>
                            <div class="invalid-feedback">الرجاء إدخال اسم البراند.</div>
                        </div>


                        <!-- الصورة الحالية -->
                        @if($brand->logo)
                            <div class="col-md-12 mb-2">
                                <label class="form-label">الصورة الحالية :</label><br>
                                <img src="{{ asset('storage/' . $brand->logo) }}" alt="{{ $brand->name }}" width="80">
                            </div>
                        @endif

                        <!-- رفع الصورة -->
                        <div class="col-md-12">
                            <label for="edit_image_{{ $brand->id }}" class="form-label">تغيير صورة القسم :</label>
                            <input type="file" name="image" id="edit_image_{{ $brand->id }}" class="form-control"
                                accept="image/*">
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