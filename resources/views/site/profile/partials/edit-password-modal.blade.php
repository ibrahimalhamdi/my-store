<div class="modal fade theme-modal-2" id="edit-password" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('profile.password.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h3 class="fw-semibold">Edit Password</h3>
                    <button class="btn btn-close" type="button" data-bs-dismiss="modal">
                        <i class="ri-close-line"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-xxl-12">
                            <div class="form-box">
                                <label for="current_password" class="form-label">Current Password</label>
                                <input id="current_password" type="password" name="current_password"
                                    class="form-control" placeholder="Enter Current Password" required>
                            </div>
                        </div>
                        <div class="col-xxl-12">
                            <div class="form-box">
                                <label for="password" class="form-label">New Password</label>
                                <input id="password" type="password" name="password" class="form-control"
                                    placeholder="Enter New Password" required>
                            </div>
                        </div>
                        <div class="col-xxl-12">
                            <div class="form-box">
                                <label for="password_confirmation" class="form-label">Confirm Password</label>
                                <input id="password_confirmation" type="password" name="password_confirmation"
                                    class="form-control" placeholder="Enter Confirm Password" required>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3 d-flex align-items-center justify-content-end gap-2">
                        <button class="btn btn-md btn-outline fw-bold" type="button" data-bs-dismiss="modal">
                            Cancel
                        </button>
                        <button class="btn btn-solid" type="submit">
                            Submit
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>