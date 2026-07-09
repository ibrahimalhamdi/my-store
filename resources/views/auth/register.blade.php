@extends('layouts.site')
@section('content')

    <!-- breadcrumb start -->
    <div class="breadcrumb-section">
        <div class="container">
            <h2>إنشاء حساب</h2>
            <nav class="theme-breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="/">الرئيسية</a>
                    </li>
                    <li class="breadcrumb-item active">إنشاء حساب</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- breadcrumb End -->


    <!--section start-->
    <section class="login-page section-b-space">
        <div class="container">
            <h3>إنشاء حساب</h3>
            <div class="theme-card">
                <form class="theme-form" method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="row">


                        <div class="col-md-6">
                            <div class="form-box">
                                <label for="review" class="form-label"> الاسم</label>
                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror"
                                    placeholder="الاســــم" name="name" value="{{ old('name') }}" required
                                    autocomplete="name" autofocus>
                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-box">
                                <label for="email" class="form-label">البريد الالكتروني</label>
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                                    placeholder="البريد الإلكتروني" name="email" value="{{ old('email') }}" required
                                    autocomplete="email">
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-box">
                                <label for="email" class="form-label">كلمة المرور</label>
                                <input id="password" type="password"
                                    class="form-control @error('password') is-invalid @enderror" placeholder="كلمة المرور"
                                    name="password" required autocomplete="new-password">
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-box">
                                <label for="review" class="form-label">تأكيد كلمة المرور</label>
                                <input id="password-confirm" type="password" class="form-control"
                                    placeholder="تأكيد كلمة المرور" name="password_confirmation" required
                                    autocomplete="new-password">
                            </div>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-solid w-auto">
                                إنشاء حساب
                            </button>
                            {{-- <a href="index.html" class="btn btn-solid w-auto">create Account</a> --}}
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
    <!--Section ends-->
@endsection
