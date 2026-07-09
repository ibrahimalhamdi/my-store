<div class="modal fade theme-modal-2" id="edit-profile" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h3 class="fw-semibold">Edit Profile</h3>
                    <button class="btn btn-close" type="button" data-bs-dismiss="modal">
                        <i class="ri-close-line"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-xxl-12">
                            <div class="form-box">
                                <label for="name" class="form-label">Full Name</label>
                                <input id="name" type="text" name="name" value="{{ Auth::user()->name }}"
                                    class="form-control" placeholder="Enter Name" required>
                            </div>
                        </div>
                        <div class="col-xxl-12">
                            <div class="form-box">
                                <label for="email" class="form-label">Email</label>
                                <input id="email" type="email" name="email" value="{{ Auth::user()->email }}"
                                    class="form-control" placeholder="Enter Email" required>
                            </div>
                        </div>
                        <div class="col-xxl-12">
                            <div class="form-box">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input id="phone" type="tel" name="phone" value="{{ Auth::user()->phone }}"
                                    class="form-control" placeholder="Enter Phone Number">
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