@extends('layouts.site')
@section('content')
    <!-- breadcrumb start -->
    <div class="breadcrumb-section">
        <div class="container">
            <h2>Dashboard</h2>
            <nav class="theme-breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="index.html">Home</a>
                    </li>
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- breadcrumb End -->


    <!--  dashboard section start -->
    <section class="dashboard-section section-b-space user-dashboard-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-3">
                    <div class="dashboard-sidebar">
                        <button class="btn back-btn">
                            <i class="ri-close-line"></i><span>Close</span>
                        </button>
                        <div class="profile-top">
                            <div class="profile-top-box">
                                <div class="profile-image">
                                    <div class="position-relative">

                                        {{-- عرض الصورة إذا كانت موجودة --}}
                                        @if(Auth::user()->avatar)
                                            <div class="user-round">
                                                <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="Avatar"
                                                    class="rounded-circle" width="80" height="80">
                                            </div>
                                        @else
                                            <div class="user-round">
                                                <h4>{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</h4>
                                            </div>
                                        @endif

                                        {{-- أيقونة رفع الصورة --}}
                                        <form method="POST" action="{{ route('profile.avatar.update') }}"
                                            enctype="multipart/form-data" class="user-icon">
                                            @csrf
                                            <input type="file" name="avatar" accept="image/*" onchange="this.form.submit()">
                                            <i class="ri-image-edit-line d-lg-block d-none"></i>
                                            <i class="ri-pencil-fill edit-icon d-lg-none"></i>
                                        </form>

                                    </div>
                                </div>
                            </div>
                            <div class="profile-detail">
                                <h5>{{ Auth::user()->name }}</h5>
                                <h6>{{ Auth::user()->email }}</h6>
                            </div>
                        </div>
                        <div class="faq-tab">
                            <ul id="pills-tab" role="tablist" class="nav nav-tabs">
                                <li role="presentation" class="nav-item">
                                    <button class="nav-link active" id="info-tab" data-bs-toggle="tab"
                                        data-bs-target="#info-tab-pane" type="button" role="tab" aria-selected="true">
                                        <i class="ri-home-line"></i>
                                        لوحة القيادة
                                    </button>
                                </li>
                                <li role="presentation" class="nav-item">
                                    <button class="nav-link" id="address" data-bs-toggle="modal"
                                        data-bs-target="#delete-account" type="button" role="tab" aria-selected="false"
                                        tabindex="-1">
                                        <i class="ri-delete-bin-line"></i> حذف الحساب
                                    </button>
                                </li>
                                <li role="presentation" class="nav-item logout-cls">
                                    <a href="#logout" data-bs-toggle="modal" class="btn loagout-btn">
                                        <i class="ri-logout-box-r-line"></i> تسجيل الخروج
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-9">
                    <button class="show-btn btn d-lg-none d-block">Show Menu</button>
                    <div class="faq-content tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="info-tab-pane" role="tabpanel">
                            <div class="counter-section">

                                {{-- رسالة ترحيبية --}}
                                <div class="welcome-msg">
                                    <h4>Hello, {{ Auth::user()->name }}!</h4>
                                    <p>
                                        From your My Account Dashboard you have the ability to view a snapshot of your
                                        recent account activity and update your account information. Select a link below
                                        to view or edit information.
                                    </p>
                                </div>

                                {{-- Counters --}}
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="counter-box">
                                            <img src="{{ asset('assets/site/assets/images/dashboard/balance.png') }}" alt=""
                                                class="img-fluid">
                                            <div>
                                                <h3>$12.00</h3>
                                                <h5>إجمالي الرصيد</h5>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="counter-box">
                                            <img src="{{ asset('assets/site/assets/images/dashboard/points.png') }}" alt=""
                                                class="img-fluid">
                                            <div>
                                                <h3>2530</h3>
                                                <h5>إجمالي النقاط</h5>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="counter-box">
                                            <img src="{{ asset('assets/site/assets/images/dashboard/order.png') }}" alt=""
                                                class="img-fluid">
                                            <div>
                                                <h3>15</h3>
                                                <h5>إجمالي الطلبات</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{-- معلومات الحساب --}}
                                <div class="box-account box-info">
                                    <div class="box-head">
                                        <h4>Account Information</h4>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <div class="box">
                                                <ul class="box-content">
                                                    <li class="w-100">
                                                        <h6>الاســم: {{ Auth::user()->name }}</h6>
                                                    </li>
                                                    <li class="w-100">
                                                        <h6>رقم الهاتف:
                                                            {{ Auth::user()->phone  }}
                                                        </h6>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- بيانات تسجيل الدخول --}}
                                    <div class="box mt-3">
                                        <div class="box-head">
                                            <h4>Login Details</h4>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <h6>Email: {{ Auth::user()->email }}</h6>
                                                <a href="#edit-profile" data-bs-toggle="modal">Edit</a>
                                            </div>
                                            <div class="col-sm-6">
                                                <h6>Password: ●●●●●●</h6>
                                                <a href="#edit-password" data-bs-toggle="modal">Edit</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--  dashboard section end -->

    {{-- Modals لتعديل البيانات --}}
    @include('site.profile.partials.edit-profile-modal')
    @include('site.profile.partials.edit-password-modal')
    @include('site.profile.partials.delete-user-form')

@endsection