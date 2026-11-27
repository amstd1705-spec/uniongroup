@extends('layouts.app')

@section('title', __('Dashboard | ICSoLT 2027'))

@section('content')
<section class="inner-hero inner-hero-compact">
    <div class="container inner-hero-content">
        <nav class="breadcrumbs" aria-label="{{ __('Breadcrumb') }}">
            <a href="{{ route('home') }}">{{ __('Home') }}</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">{{ __('Dashboard') }}</span>
        </nav>
        <p class="eyebrow eyebrow-on-dark">{{ __('Portal Workspace') }} · {{ __($user['role_label']) }}</p>
        <h1>{{ __('Welcome, :name', ['name' => $user['name']]) }}</h1>
        <p>{{ __($panels['subtitle']) }}</p>
        <form method="POST" action="{{ route('logout') }}" class="dashboard-logout-form">
            @csrf
            <button type="submit" class="button button-outline-light">{{ __('Sign out') }}</button>
        </form>
    </div>
</section>

<section class="section dashboard-section">
    <div class="container">
        <div class="dashboard-user-bar">
            <div>
                <span class="overline">{{ __('Signed in as') }}</span>
                <strong>{{ $user['email'] }}</strong>
            </div>
            <span class="info-tag">{{ __($user['role_label']) }}</span>
        </div>

        <div class="info-grid info-grid-4 dashboard-stats">
            @foreach ($panels['stats'] as $stat)
                <article class="info-card">
                    <span class="info-tag">{{ __($stat['label']) }}</span>
                    <h3>{{ __($stat['value']) }}</h3>
                </article>
            @endforeach
        </div>

        <div class="dashboard-panel-list">
            <h2>{{ __('Role Modules') }}</h2>
            <div class="info-grid info-grid-3">
                @foreach ($panels['items'] as $item)
                    <article class="info-card">
                        <span class="info-tag">{{ __($item['status']) }}</span>
                        <h3>{{ __($item['title']) }}</h3>
                        <p>{{ __($item['detail']) }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endsection
