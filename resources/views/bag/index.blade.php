{{--
  Bag. Pieces are kept in this browser only (pliette.js stores their slugs under "pl-bag"); nothing is held
  and nothing can be ordered: checkout stays closed until payment and delivery are decided.
  Laravel: pass the bag's pieces as $products. The static build ($static) renders every piece hidden and
  bag.js shows the ones in the bag.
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
      $subtotal = ($static ?? false) ? 0 : $products->filter(fn ($p) => $p->stock > 0 && !is_null($p->price))->sum('price');
    @endphp
    <x-pl.page-head :title="__('Your bag')"><span class="pl-pagehead__n" data-bg-count aria-live="polite">{{ trans_choice('{0} No pieces|{1} 1 piece|[2,*] :count pieces', $n) }}</span> {{ __('in your bag. A piece is not held for you until it is paid for.') }}</x-pl.page-head>

    <div class="pg-bag" data-bg-full @if (($static ?? false) || $products->isEmpty()) hidden @endif>
      <ul class="pg-bag__list" data-bg-list aria-label="{{ __('Pieces in your bag') }}">
        @foreach ($products as $p)
        @php
          $front = $p->images->front;
          $sold = $p->stock < 1;
        @endphp
        <li class="pg-line" data-bg-slug="{{ $p->slug }}" data-bg-price="{{ $sold || is_null($p->price) ? '' : $p->price }}" @if ($sold) data-bg-sold @endif @if ($static ?? false) hidden @endif>
          <a class="pg-line__media" href="{{ route('products.show', $p->slug) }}" tabindex="-1" aria-hidden="true"><img src="{{ asset($front->src) }}" width="{{ $front->width }}" height="{{ $front->height }}" alt="" loading="lazy" decoding="async"></a>
          <div class="pg-line__body">
            <span class="pl-card__brand">{{ $p->brand }}</span>
            <a class="pg-line__name" href="{{ route('products.show', $p->slug) }}">{{ $p->name }}{{ __(', ') }}{{ mb_strtolower($p->colour) }}</a>
            <span class="pl-card__meta">{{ __('Size') }} <bdi dir="ltr">{{ $p->size }}@if ($p->size_note) ({{ $p->size_note }})@endif</bdi>@if ($p->grade_name ?? null) · {{ $p->grade_name }}@endif</span>
            <form method="post" action="{{ route('bag.remove') }}" data-bg-remove-form>
              {!! csrf_field() !!}
              <input type="hidden" name="product" value="{{ $p->id }}">
              <button class="pg-line__remove" type="submit" data-bg-remove aria-label="{{ __('Remove :name from your bag', ['name' => $p->name]) }}">{{ __('Remove') }}</button>
            </form>
          </div>
          <span class="pg-line__price">@if ($sold){{ __('Sold') }}@elseif (is_null($p->price)){{ __('Price not set') }}@else{{ __('EGP :price', ['price' => number_format($p->price)]) }}@endif</span>
        </li>
        @endforeach
      </ul>

      <aside class="pg-sum" aria-labelledby="sum-title">
        <h2 class="pg-help__sub" id="sum-title">{{ __('Summary') }}</h2>
        <dl class="pg-sum__rows">
          <div><dt>{{ __('Pieces') }}</dt><dd data-bg-subtotal>{{ __('EGP :price', ['price' => number_format($subtotal)]) }}</dd></div>
          <div><dt>{{ __('Delivery') }}</dt><dd class="pg-sum__tbc">{{ __('Not set yet') }}</dd></div>
        </dl>
        <button class="pl-btn pl-btn--block" type="button" disabled aria-describedby="sum-note">{{ __('Checkout') }}</button>
        <p class="pl-small pg-sum__note" id="sum-note">{{ __('Checkout is not open yet: payment and delivery are still being set up, so nothing can be ordered here for now.') }}</p>
      </aside>
    </div>

    <div class="pg-empty" data-bg-empty @if (!($static ?? false) && $products->isNotEmpty()) hidden @endif>
      <p class="pg-empty__title">{{ __('Your bag is empty.') }}</p>
      <p class="pl-text">{{ __('Add a piece from its page to keep it here while you decide.') }}</p>
      <a class="pl-btn pl-btn--secondary" href="{{ route('shop') }}">{{ __('See every piece') }}</a>
    </div>
  </div>
</main>
@include('home.footer')
@endsection

@push('scripts')
<script src="{{ asset('js/pliette.js') }}" defer></script>
@if ($static ?? false)
<script src="{{ asset('js/bag.js') }}" defer></script>
@endif
@endpush
