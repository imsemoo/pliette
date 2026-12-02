{{--
  Product card. Shows only what the record holds: a missing price is flagged, never filled in,
  the grade badge appears only for one of the four grades, and "1 of 1" only when exactly one exists.
--}}
@props(['product', 'sizes' => '(max-width: 767px) 50vw, (max-width: 1279px) 33vw, 300px'])
@php
    $p = $product;
    $front = $p->images->front;
    $sold = $p->stock < 1;
    $srcset = preg_replace_callback('/(\S+\.webp)/', fn ($m) => asset($m[1]), $front->srcset);
@endphp
<article {{ $attributes->class(['pl-card', 'pl-card--sold' => $sold]) }}>
  <div class="pl-card__media">
    <img src="{{ asset($front->src) }}" srcset="{{ $srcset }}" sizes="{{ $sizes }}" width="{{ $front->width }}" height="{{ $front->height }}" alt="{{ $front->alt }}" loading="lazy" decoding="async" @class(['is-scene' => $front->styled ?? false])>
    @if ($front->styled ?? false)<span class="pl-media-note">{{ __('Styled image') }}</span>@endif
    <span class="pl-card__corner"></span>
    <div class="pl-card__badges">
      @if ($sold)<span class="pl-badge pl-badge--sold">{{ __('Sold') }}</span>@elseif ($p->grade)<span class="pl-badge">{{ $p->grade }}</span>@else<span class="pl-badge pl-badge--missing">{{ __('Grade not set') }}</span>@endif
    </div>
    @unless ($sold)
    <button class="pl-wish pl-card__wish" type="button" data-pl-toggle data-pl-save="{{ $p->slug }}" aria-pressed="false" aria-label="{{ __('Save :brand :name to wishlist', ['brand' => $p->brand, 'name' => $p->name]) }}"><x-pl.icon name="wishlist" /></button>
    @endunless
  </div>
  <div class="pl-card__body">
    <span class="pl-card__brand">@if ($p->archive ?? false){{ __('Archive :brand', ['brand' => $p->brand]) }}@else{{ $p->brand }}@endif</span>
    <a class="pl-card__name" href="{{ route('products.show', $p->slug) }}">{{ $p->name }}{{ __(', ') }}{{ mb_strtolower($p->colour) }}</a>
    <span class="pl-card__meta">{{ __('Size') }} <bdi dir="ltr">{{ $p->size }}@if ($p->size_note) ({{ $p->size_note }})@endif</bdi> · @if ($p->grade_name ?? $p->condition){{ $p->grade_name ?? $p->condition }}@else<span class="pl-card__price--missing">{{ __('condition not set') }}</span>@endif</span>
    <div class="pl-card__row">
      @if ($sold)
      <span class="pl-card__price">{{ __('Sold') }}</span><span class="pl-card__stock">{{ __('Gone to a good home') }}</span>
      @else
      @if (is_null($p->price))<span class="pl-card__price pl-card__price--missing">{{ __('Price not set') }}</span>@else<span class="pl-card__price">{{ __('EGP :price', ['price' => number_format($p->price)]) }}</span>@endif
      <span class="pl-card__stock">@if ($p->stock === 1){{ __('1 of 1') }} <span class="pl-seal"></span>@else{{ __(':n available', ['n' => $p->stock]) }} @endif</span>
      @endif
    </div>
  </div>
</article>
