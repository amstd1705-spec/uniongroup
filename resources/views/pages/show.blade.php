@extends('layouts.app')
@use('App\Support\Site')

@section('title', $page['title'] . ' | ' . \App\Models\SiteSetting::getValue('site_short_name'))
@section('meta_description', $page['lead'])

@section('content')
@php
    $hasSidebar = count($trail) > 1;
    $parents = array_slice($trail, 0, -1);
@endphp
<section class="inner-hero inner-hero-compact">
    <div class="container inner-hero-content">
        <nav class="breadcrumbs" aria-label="{{ __('Breadcrumb') }}">
            <a href="{{ route('home') }}">{{ __('Home') }}</a>
            @foreach ($parents as $parent)
                <span aria-hidden="true">/</span>
                @if (! empty($parent['path']))
                    <a href="{{ Site::href($parent['path']) }}">{{ $parent['label'] }}</a>
                @else
                    <span>{{ $parent['label'] }}</span>
                @endif
            @endforeach
            <span aria-hidden="true">/</span>
            <span aria-current="page">{{ $page['title'] }}</span>
        </nav>
        <p class="eyebrow eyebrow-on-dark">{{ $page['eyebrow'] }}</p>
        <h1>{{ $page['title'] }}</h1>
        <p>{{ $page['lead'] }}</p>
        @isset($page['cta'])
            <a class="button button-gold" href="{{ Site::href($page['cta']['href']) }}">{{ $page['cta']['label'] }} <svg class="icon"><use href="#icon-arrow"/></svg></a>
        @endisset
    </div>
</section>

<section class="section page-section">
    <div class="container page-layout {{ $hasSidebar ? 'has-sidebar' : '' }}">
        @if ($hasSidebar)
            <aside class="section-nav" aria-label="{{ $trail[0]['label'] }}">
                <p class="section-nav-title">{{ $trail[0]['label'] }}</p>
                <button class="section-nav-toggle" type="button" aria-expanded="false" aria-controls="section-nav-body">
                    <span>{{ __('In this section:') }} <strong>{{ $trail[0]['label'] }}</strong></span>
                </button>
                <div class="section-nav-body" id="section-nav-body">
                    @include('pages.partials.nav-tree', ['nodes' => $trail[0]['children'] ?? [], 'current' => $path])
                </div>
            </aside>
        @endif

        <div class="page-content">
            @foreach ($page['blocks'] as $block)
                <section class="page-block block-{{ $block['type'] }}">
                    @include('pages.blocks.' . $block['type'], ['block' => $block, 'path' => $path])
                </section>
            @endforeach
        </div>
    </div>
</section>
@endsection
