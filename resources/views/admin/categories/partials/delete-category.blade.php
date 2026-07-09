<div class="modal fade theme-modal-2" id="deleteCategoryModal-{{ $category->id }}" data-bs-backdrop="static"
    tabindex="-1">
    <div class=" modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body p-3">
                <div class="trash-box text-center">
                    <i class="ri-delete-bin-line icon-box"></i>
                    <h5 class="modal-title">Delete Item?</h5>
                    <p>This Item Will Be Deleted Permanently. You Can't Undo This Action.
                    </p>
                    <div class="mt-3 d-flex align-items-center justify-content-center gap-2">
                        <button class="btn btn-md btn-outline fw-bold" data-bs-dismiss="modal">No</button>
                        <form action="{{ route('category.destroy', $category->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bottom_btn btn btn-sm btn-outline text-danger">حذف</button>
                        </form>
                        {{-- <button class="btn btn-solid" data-bs-dismiss="modal">Yes</button> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>