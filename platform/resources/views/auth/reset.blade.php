@extends('layouts.app')
@section('title', 'كلمة مرور جديدة')
@section('no_footer', true)

@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <img class="logo" src="{{ asset('img/icon.png') }}" alt="">
        <h1>كلمة مرور جديدة<span class="dot">.</span></h1>
        <p>اختار كلمة مرور قوية، 8 أحرف على الأقل. بعدها نطلعك من كل الأجهزة حتى تدخل بالكلمة الجديدة.</p>
        <form method="POST" action="{{ route('password.update') }}" data-once>
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <input type="hidden" name="email" value="{{ $email }}">
            <div class="field">
                <label for="password">كلمة المرور الجديدة</label>
                <input class="input @error('password') is-invalid @enderror" id="password" name="password" type="password" autocomplete="new-password" dir="ltr" minlength="8" required autofocus>
                @error('password')<span class="err">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="password_confirmation">تأكيد كلمة المرور</label>
                <input class="input" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" dir="ltr" minlength="8" required>
            </div>
            <button class="btn btn-primary btn-block" type="submit">حفظ كلمة المرور</button>
        </form>
    </div>
</div>
@endsection
