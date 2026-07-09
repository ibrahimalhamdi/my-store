@extends('layouts.site')

@section('content')
    <!--section start-->
    <section class="login-page section-b-space">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <h3>إعادة تعيين كلمة المرور</h3>
                    <div class="theme-card">
                        <form class="theme-form" method="POST" action="{{ route('password.store') }}">
                            @csrf

                            <!-- Password Reset Token -->
                            <input type="hidden" name="token" value="{{ $request->route('token') }}">

                            <!-- Email -->
                            <div class="form-box">
                                <label for="email" class="form-label">البريد الإلكتروني</label>
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                                    name="email" value="{{ old('email', $request->email) }}" required autofocus>
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <!-- New Password -->
                            <div class="form-box">
                                <label for="password" class="form-label">كلمة المرور الجديدة</label>
                                <input id="password" type="password"
                                    class="form-control @error('password') is-invalid @enderror" name="password" required
                                    autocomplete="new-password">
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <!-- Confirm Password -->
                            <div class="form-box">
                                <label for="password_confirmation" class="form-label">تأكيد كلمة المرور</label>
                                <input id="password_confirmation" type="password"
                                    class="form-control @error('password_confirmation') is-invalid @enderror"
                                    name="password_confirmation" required autocomplete="new-password">
                                @error('password_confirmation')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-solid">تحديث كلمة المرور</button>
                        </form>
                    </div>
                </div>

                <div class="col-lg-6 right-login">
                    <h3>مساعدة</h3>
                    <div class="theme-card authentication-right">
                        <h6 class="title-font">هل تحتاج إلى مساعدة؟</h6>
                        <p>أدخل بريدك الإلكتروني وكلمة مرور جديدة لإعادة تعيين كلمة المرور الخاصة بك. إذا واجهت مشكلة، يمكنك
                            إعادة طلب رابط إعادة التعيين من صفحة <a href="{{ route('password.request') }}">نسيت كلمة
                                المرور</a>.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--Section ends-->
@endsection