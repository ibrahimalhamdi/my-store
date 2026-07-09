<!-- logout starts -->
<div class="modal fade theme-modal-2 exit-modal" id="logout" data-bs-backdrop="static" tabindex="-1">
    <div class=" modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body p-3">
                <i class="ri-question-line icon-box"></i>
                <h5 class="modal-title">Confirmation</h5>
                <p>هل انت متأكد من تسجيل الخروج ..؟</p>
                <div class="mt-3 d-flex align-items-center justify-content-center gap-2">
                    <button class="btn btn-md btn-outline fw-bold" data-bs-dismiss="modal">لا</button>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <a href="{{ route('logout') }}" onclick="event.preventDefault();this.closest('form').submit();"
                            class="btn btn-solid">نعم</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- logout end -->
