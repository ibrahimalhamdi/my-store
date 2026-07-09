<!-- Edit Category Modal -->
<div class="modal fade" id="editCategoryModal-{{ $category->id }}" tabindex="-1" aria-labelledby="editCategoryLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold" id="editCategoryLabel">تعديل القسم</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="إغلاق"></button>
            </div>

            <form action="{{ route('category.update', $category->id) }}" method="POST" enctype="multipart/form-data"
                class="needs-validation" novalidate>
                @csrf
                @method('PUT')

                <div class="modal-body">
                    <div class="row g-3">

                        <!-- الاسم -->
                        <div class="col-md-6">
                            <label for="edit_name_{{ $category->id }}" class="form-label">اسم القسم :</label>
                            <input type="text" name="name" id="edit_name_{{ $category->id }}" class="form-control"
                                value="{{ $category->name }}" required>
                            <div class="invalid-feedback">الرجاء إدخال اسم القسم.</div>
                        </div>

                        <!-- الوصف -->
                        <div class="col-md-6">
                            <label for="edit_description_{{ $category->id }}" class="form-label">الوصف :</label>
                            <input type="text" name="description" id="edit_description_{{ $category->id }}"
                                class="form-control" value="{{ $category->description }}">
                        </div>

                        <!-- اختيار القسم الرئيسي (للفروع) -->
                        <div class="col-md-6">
                            <label for="edit_parent_id_{{ $category->id }}" class="form-label">تابع لقسم رئيسي
                                (اختياري):</label>
                            <select name="parent_id" id="edit_parent_id_{{ $category->id }}" class="form-select">
                                <option value="">قسم رئيسي</option>
                                @foreach($mainCategories as $main)
                                    <option value="{{ $main->id }}" {{ $category->parent_id == $main->id ? 'selected' : '' }}>
                                        {{ $main->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- الصورة الحالية -->
                        @if($category->image)
                            <div class="col-md-12 mb-2">
                                <label class="form-label">الصورة الحالية :</label><br>
                                <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}"
                                    width="80">
                            </div>
                        @endif

                        <!-- رفع الصورة -->
                        <div class="col-md-12">
                            <label for="edit_image_{{ $category->id }}" class="form-label">تغيير صورة القسم :</label>
                            <input type="file" name="image" id="edit_image_{{ $category->id }}" class="form-control"
                                accept="image/*">
                        </div>

                        <!-- التفعيل -->
                        <div class="col-md-12 mt-2">
                            <div class="form-check">
                                <input type="checkbox" name="is_active" id="edit_is_active_{{ $category->id }}"
                                    class="form-check-input" {{ $category->is_active ? 'checked' : '' }}>
                                <label for="edit_is_active_{{ $category->id }}" class="form-check-label">تفعيل
                                    القسم</label>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">
                        <i class="fa fa-save me-1"></i> حفظ التعديلات
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                </div>
            </form>
        </div>
    </div>
</div>