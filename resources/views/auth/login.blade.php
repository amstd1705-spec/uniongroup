@extends('layouts.app')

@section('title', __('Portal Login | ICSoLT 2027'))
@section('meta_description', __('Sign in to the ICSoLT 2027 portal as Super Admin, Reviewer, Peserta, or Keuangan.'))

@section('content')
<section class="inner-hero inner-hero-compact">
    <div class="container inner-hero-content">
        <nav class="breadcrumbs" aria-label="{{ __('Breadcrumb') }}">
            <a href="{{ route('home') }}">{{ __('Home') }}</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">{{ __('Login') }}</span>
        </nav>
        <p class="eyebrow eyebrow-on-dark">{{ __('ICSoLT Portal') }}</p>
        <h1>{{ __('Sign in to your account') }}</h1>
        <p>{{ __('Access your role-based conference workspace for Super Admin, Reviewer, Peserta, or Keuangan.') }}</p>
    </div>
</section>

<section class="section auth-section">
    <div class="container form-layout">
        <div class="form-main">
            <p class="eyebrow">{{ __('Account authentication') }}</p>
            <h2>{{ __('Portal Login') }}</h2>

            @if ($errors->any())
                <div class="page-notice is-important" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form class="conference-form" method="POST" action="{{ route('login.store') }}">
                @csrf
                <div class="form-grid">
                    <div class="form-field form-field-wide">
                        <label for="login-email">{{ __('Email') }}</label>
                        <input id="login-email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>
                    </div>
                    <div class="form-field form-field-wide">
                        <label for="login-password">{{ __('Password') }}</label>
                        <input id="login-password" name="password" type="password" autocomplete="current-password" required>
                    </div>
                    <div class="form-field form-field-wide">
                        <label class="auth-remember">
                            <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                            <span>{{ __('Keep me signed in') }}</span>
                        </label>
                    </div>
                </div>
                <button class="button button-gold" type="submit">{{ __('Sign in') }} <svg class="icon"><use href="#icon-arrow"/></svg></button>
            </form>
        </div>

        <aside class="form-sidebar auth-accounts-aside">
            <span class="overline">{{ __('Available role accounts') }}</span>
            <h3>{{ __('Seeded portal accounts') }}</h3>
            <p>{{ __('Select an account below to pre-fill the login form (default password: password).') }}</p>
            <div class="demo-account-list">
                @foreach ($demoAccounts as $account)
                    <button
                        type="button"
                        class="demo-account-btn"
                        data-fill-login
                        data-email="{{ $account['email'] }}"
                        data-password="{{ $account['password'] }}"
                    >
                        <strong>{{ \App\Models\User::ROLES[$account['role']] ?? $account['role'] }}</strong>
                        <span>{{ $account['email'] }}</span>
                    </button>
                @endforeach
            </div>
        </aside>
    </div>
</section>
@endsection
