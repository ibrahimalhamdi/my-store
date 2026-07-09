@extends('layouts.site')
@section('content')

    <!-- breadcrumb start -->
    <div class="breadcrumb-section">
        <div class="container">
            <h2>تسجيل الدخول</h2>
            <nav class="theme-breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="/">الرئيسية</a>
                    </li>
                    <li class="breadcrumb-item active">تسجيل الدخول</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- breadcrumb End -->


    <!--section start-->
    <section class="login-page section-b-space">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <h3>تسجيل</h3>
                    <div class="theme-card">
                        <form class="theme-form" method="POST" action="{{ route('login') }}">
                            @csrf
                            <div class="form-box">
                                <label for="email" class="form-label">البريد الإلكتروني</label>
                                <input id="email." type="email" class="form-control @error('email') is-invalid @enderror"
                                    placeholder="البريد الإلكتروني" name="email" value="{{ old('email') }}" required
                                    autocomplete="email" autofocus>
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="form-box">
                                <label for="review" class="form-label">كلمة المرور</label>
                                <input id="password" type="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    placeholder="ادخل كلمة المرور" name="password" required autocomplete="current-password">
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="form-box">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label" for="remember">
                                    تذكرني
                                </label>
                            </div>

                            <button type="submit" class="btn btn-solid">تسجيل الدخول</button>
                            <!-- Route::has('password.request') -->
                            <a class="btn btn-link" href="{{ route('password.request') }}">
                                نسيت كلمة المرور؟
                            </a>
                        </form>
                    </div>
                </div>
                <div class="col-lg-6 right-login">
                    <h3>عميل جديد</h3>
                    <div class="theme-card authentication-right">
                        <h6 class="title-font">إنشاء حساب</h6>
                        <p>سجّل حسابًا مجانيًا في متجرنا. التسجيل سريع وسهل. يُمكّنك من الطلب من متجرنا. لبدء التسوق، انقر
                            على "تسجيل".</p>
                        <a href="/register" class="btn btn-solid">إنشاء حساب</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--Section ends-->
@endsection