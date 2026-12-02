{{--
  Search. A GET form (q) to this page. Laravel: the controller searches and passes $products (matches) and $q.
  The static build ($static) renders every piece hidden with its searchable text, and search.js filters as you type.
--}}
@extends('layouts.site')

@php($q = $q ?? '')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pages.css') }}">
@endpush

@section('body')
@include('home.top-bar', ['barDark' => false])
<main id="top" tabindex="-1" class="pg">
  <div class="pl-container">
    <x-pl.page-head :title="__('Search')" />

    <form class="pg-search" method="get" action="{{ route('search') }}" role="search" data-se-form>
      <label class="pl-sr" for="q">{{ __('Search by brand, piece, colour or fabric') }}</label>
      <div class="pl-search pg-search__field">
        <x-pl.icon name="search" />
        <input class="pl-search__input pg-search__input" id="q" type="search" name="q" value="{{ $q }}" placeholder="{{ __('Brand, piece, colour or fabric') }}" autocomplete="off" spellcheck="false" data-se-input>
        <button class="pl-btn" type="submit" data-se-submit>{{ __('Search') }}</button>
      </div>
      <p class="pl-data pg-search__count" data-se-count aria-live="polite">@if ($q !== '' && !($static ?? false)){{ trans_choice('{0} No pieces for “:q”|{1} 1 piece for “:q”|[2,*] :count pieces for “:q”', $products->count(), ['q' => $q]) }}@endif</p>
    </form>

    <ul class="pl-products pg-grid" data-se-grid aria-label="{{ __('Results') }}" @if (!($static ?? false) && $products->isEmpty()) hidden @endif>
      @foreach ($products as $product)
      <li data-se-text="{{ mb_strtolower(implode(' ', array_filter([$product->brand, $product->name, $product->colour, $product->category, $product->fabric, ($product->archive ?? false) ? 'archive' : null]))) }}" @if ($static ?? false) hidden @endif><x-pl.product-card :product="$product" /></li>
      @endforeach
    </ul>

    <div class="pg-empty" data-se-empty @if (($static ?? false) || $products->isNotEmpty() || $q === '') hidden @endif>
      <p class="pg-empty__title">{{ __('Nothing by that name, yet.') }}</p>
      <p class="pl-text">{{ __('Each piece is listed once and new ones arrive as we find them. Try a brand or a colour, or see every piece.') }}</p>
      <a class="pl-btn pl-btn--secondary" href="{{ route('shop') }}">{{ __('See every piece') }}</a>
    </div>
  </div>
</main>
@include('home.footer')
@endsection

@push('scripts')
<script src="{{ asset('js/pliette.js') }}" defer></script>
@if ($static ?? false)
<script src="{{ asset('js/search.js') }}" defer></script>
@endif
@endpush
