@extends('layouts.app')
@section('title', 'نسيت كلمة المرور')
@section('no_footer', true)

@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <img class="logo" src="{{ asset('img/icon.png') }}" alt="">
        <h1>نسيت كلمة المرور<span class="dot">.</span></h1>
        <p>اكتب رقمك أو إيميلك، ونرسل رابط لتعيين كلمة جديدة على الإيميل المربوط بحسابك.</p>
        <form method="POST" action="{{ route('password.email') }}" data-once>
            @csrf
            <div class="field">
                <label for="login">رقم الهاتف أو الإيميل</label>
                <input class="input @error('login') is-invalid @enderror" id="login" name="login" dir="ltr" autocomplete="username" value="{{ old('login') }}" placeholder="07XXXXXXXXX" required autofocus>
                @error('login')<span class="err">{{ $message }}</span>@enderror
            </div>
            <button class="btn btn-primary btn-block" type="submit">أرسل الرابط</button>
        </form>
        <p class="auth-alt"><a href="{{ route('login') }}">رجوع لتسجيل الدخول</a></p>
        <p class="tiny" style="text-align:center;margin:12px 0 0">حسابك ما بيه إيميل؟ راسلنا على واتساب <a class="ltr" href="https://wa.me/964{{ ltrim(config('academy.whatsapp'), '0') }}">0776 663 7444</a></p>
    </div>
</div>
@endsection
