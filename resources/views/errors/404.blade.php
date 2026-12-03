{{-- Not found: says so plainly and offers the ways back. Laravel renders it without page data, so it sets its own title. --}}
@extends('layouts.site', ['title' => $title ?? __('Page not found | Pliette'), 'description' => $description ?? __('This page does not exist at Pliette.')])

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pages.css') }}">
@endpush

@section('body')
@include('home.top-bar', ['barDark' => false])
<main id="top" tabindex="-1" class="pg">
  <div class="pl-container">
    <div class="pg-lost">
      <p class="pl-data">404</p>
      <h1 class="pl-pagehead__title">{{ __('This page is not here.') }}</h1>
      <x-pl.fold />
      <p class="pl-text">{{ __('The address may be mistyped, or the page has moved. A piece that sold stays on the site, so its link still works.') }}</p>
      <div class="pg-lost__ways">
        <a class="pl-btn" href="{{ route('shop') }}">{{ __('See every piece') }}</a>
        <a class="pl-btn pl-btn--secondary" href="{{ route('search') }}">{{ __('Search') }}</a>
        <a class="pg-back" href="{{ route('home') }}">{{ __('Back to the home page') }} <x-pl.icon name="arrow" /></a>
      </div>
    </div>
  </div>
</main>
@include('home.footer')
@endsection

@push('scripts')
<script src="{{ asset('js/pliette.js') }}" defer></script>
@endpush
