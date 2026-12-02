{{--
  One piece shown large with its tag: used instead of the card grid while the catalogue holds
  fewer than three pieces, so a short list reads as a choice rather than an empty shelf.
  Same honesty rules as the card: missing price and grade are flagged, never filled in.
--}}
@props(['product'])
@php
    $p = $product;
    $front = $p->images->front;
    $back = $p->images->back ?? null;
    $withAssets = fn ($srcset) => preg_replace_callback('/(\S+\.webp)/', fn ($m) => asset($m[1]), $srcset);
@endphp
<article {{ $attributes->class('pl-feature') }}>
  {{-- Front and back stack in the same frame; pliette.js reveals the Front/Back buttons and swaps them.
       Without JavaScript only the front shows. --}}
  <div class="pl-feature__media" @if ($back) data-pl-views @endif>
    <img class="pl-view is-on" src="{{ asset($front->src) }}" srcset="{{ $withAssets($front->srcset) }}" sizes="(max-width: 767px) 100vw, 40vw" width="{{ $front->width }}" height="{{ $front->height }}" alt="{{ $front->alt }}" loading="lazy" decoding="async" @class(['is-scene' => $front->styled ?? false])>
    @if ($back)
    <img class="pl-view @if ($back->styled ?? false) is-scene @endif" src="{{ asset($back->src) }}" srcset="{{ $withAssets($back->srcset) }}" sizes="(max-width: 767px) 100vw, 40vw" width="{{ $back->width }}" height="{{ $back->height }}" alt="{{ $back->alt }}" loading="lazy" decoding="async" aria-hidden="true">
    <div class="pl-views" role="group" aria-label="{{ __('Photo of :name', ['name' => $p->name]) }}" hidden><button type="button" aria-pressed="true" data-pl-view="0">{{ __('Front') }}</button><button type="button" aria-pressed="false" data-pl-view="1">{{ __('Back') }}</button></div>
    @endif
    @if ($front->styled ?? false)<span class="pl-media-note">{{ __('Styled image') }}</span>@endif
    <span class="pl-card__corner"></span>
    <div class="pl-card__badges">@if ($p->grade)<span class="pl-badge">{{ $p->grade }}</span>@else<span class="pl-badge pl-badge--missing">{{ __('Grade not set') }}</span>@endif</div>
  </div>
  <div class="pl-feature__body">
    <p class="pl-data">@if ($p->archive ?? false){{ __('Archive :brand', ['brand' => $p->brand]) }}@else{{ $p->brand }}@endif</p>
    <h3 class="pl-h1 pl-feature__name"><a href="{{ route('products.show', $p->slug) }}">{{ $p->name }}{{ __(', ') }}<i>{{ mb_strtolower($p->colour) }}</i></a></h3>
    <dl class="pl-feature__tag">
      <dt>{{ __('Size') }}</dt><dd><bdi dir="ltr">{{ $p->size }}@if ($p->size_note) ({{ $p->size_note }})@endif</bdi></dd>
      <dt>{{ __('Condition') }}</dt><dd>@if ($p->grade_name ?? $p->condition){{ $p->grade_name ?? $p->condition }}@else<span class="pl-card__price--missing">{{ __('Not set') }}</span>@endif</dd>
      @if ($p->fabric)<dt>{{ __('Fabric') }}</dt><dd>{{ $p->fabric }}@if (($p->fabric_source ?? null) === 'listing') <span class="pl-small">{{ __("(from the seller's listing; care label not yet checked)") }}</span>@endif</dd>@endif
      <dt>{{ __('Price') }}</dt><dd>@if (is_null($p->price))<span class="pl-card__price--missing">{{ __('Not set') }}</span>@else {{ __('EGP :price', ['price' => number_format($p->price)]) }}@endif</dd>
      <dt>{{ __('Qty') }}</dt><dd>@if ($p->stock === 1){{ __('1 of 1') }} <span class="pl-seal"></span>@else{{ __(':n available', ['n' => $p->stock]) }} @endif</dd>
    </dl>
    <div class="pl-feature__actions">
      <a class="pl-btn" href="{{ route('products.show', $p->slug) }}">{{ __('View this piece') }}</a>
      <button class="pl-wish" type="button" data-pl-toggle data-pl-save="{{ $p->slug }}" aria-pressed="false" aria-label="{{ __('Save :brand :name to wishlist', ['brand' => $p->brand, 'name' => $p->name]) }}"><x-pl.icon name="wishlist" /></button>
    </div>
  </div>
</article>
