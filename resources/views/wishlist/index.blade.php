{{--
  Wishlist. Pieces are saved in this browser only (pliette.js keeps the slugs in localStorage; there are no accounts yet).
  Laravel, once saving moves to the server: pass the saved pieces as $products. The static build ($static) renders
  every piece hidden and wishlist.js shows the saved ones.
--}}
@extends('layouts.site')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pages.css') }}">
@endpush

@section('body')
@include('home.top-bar', ['barDark' => false])
<main id="top" tabindex="-1" class="pg">
  <div class="pl-container">
    @php
      $n = ($static ?? false) ? 0 : $products->count();
    @endphp
    <x-pl.page-head :title="__('Saved pieces')"><span class="pl-pagehead__n" data-wl-count aria-live="polite">{{ trans_choice('{0} No pieces|{1} 1 piece|[2,*] :count pieces', $n) }}</span> {{ ($static ?? false) ? __('saved in this browser. Each piece is one of one, so a saved piece can still sell.') : __('saved. Each piece is one of one, so a saved piece can still sell.') }}</x-pl.page-head>

    <ul class="pl-products pg-grid" data-wl-grid aria-label="{{ __('Saved pieces') }}" @if (!($static ?? false) && $products->isEmpty()) hidden @endif>
      @foreach ($products as $product)
      <li data-wl-slug="{{ $product->slug }}" @if ($static ?? false) hidden @endif><x-pl.product-card :product="$product" /></li>
      @endforeach
    </ul>

    <div class="pg-empty" data-wl-empty @if (!($static ?? false) && $products->isNotEmpty()) hidden @endif>
      <p class="pg-empty__title">{{ __('Nothing saved yet.') }}</p>
      <p class="pl-text">{{ __('Tap the heart on a piece to keep it here while you decide.') }}</p>
      <a class="pl-btn pl-btn--secondary" href="{{ route('shop') }}">{{ __('See every piece') }}</a>
    </div>
  </div>
</main>
@include('home.footer')
@endsection

@push('scripts')
<script src="{{ asset('js/pliette.js') }}" defer></script>
@if ($static ?? false)
<script src="{{ asset('js/wishlist.js') }}" defer></script>
@endif
@endpush
