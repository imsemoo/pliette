{{--
  Product page. Data: $product, its $category and $more (other pieces still for sale), prepared by the
  controller (build/render.php until the Laravel backend exists).
  Honesty rules as on the cards: a missing price, grade, measurement or condition note is flagged, never filled in.
  Styled images are labelled as styled; condition is judged on the photos of the piece itself.
--}}
@extends('layouts.site')

@php
    $p = $product;
    $sold = $p->stock < 1;
    $withAssets = fn ($srcset) => preg_replace_callback('/(\S+\.webp)/', fn ($m) => asset($m[1]), $srcset);
    $smallest = fn ($img) => asset(preg_split('/\s+/', trim($img->srcset))[0]);
    // gallery order: the styled room first, then the photographs of the piece
    $shots = [];
    foreach (['front' => 'Front', 'back' => 'Back'] as $side => $label) {
        if ($img = $p->images->{$side} ?? null) $shots[] = ['img' => $img, 'label' => (($img->styled ?? false) ? 'Styled image · ' : 'Photo · ') . $label, 'cutout' => false];
    }
    foreach (['front' => 'Front', 'back' => 'Back'] as $side => $label) {
        if ($img = $p->images->real->{$side} ?? null) $shots[] = ['img' => $img, 'label' => 'Photo · ' . $label, 'cutout' => true];
    }
    $first = $shots[0] ?? null;
    $hasStyled = collect($shots)->contains(fn ($s) => str_starts_with($s['label'], 'Styled'));
    $name = $p->name . ', ' . strtolower($p->colour);
    $jsonLd = [
        '@context' => 'https://schema.org', '@type' => 'Product',
        'name' => $p->brand . ' ' . $name, 'brand' => ['@type' => 'Brand', 'name' => $p->brand],
        'color' => $p->colour, 'size' => $p->size,
        'image' => array_map(fn ($s) => asset($s['img']->src), $shots),
        'offers' => array_filter([
            '@type' => 'Offer', 'priceCurrency' => 'EGP', 'price' => $p->price,
            'availability' => $sold ? 'https://schema.org/SoldOut' : 'https://schema.org/InStock',
            'itemCondition' => !$p->grade_name ? null : (in_array($p->grade, ['NWT', 'NWOT']) ? 'https://schema.org/NewCondition' : 'https://schema.org/UsedCondition'),
        ], fn ($v) => !is_null($v)),
    ];
    if ($p->fabric) $jsonLd['material'] = $p->fabric;
@endphp

@push('styles')
<link rel="stylesheet" href="{{ asset('css/product.css') }}">
@endpush

@push('head')
<script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush

@section('body')
@include('home.top-bar', ['barDark' => false])
<main id="top" tabindex="-1" class="pd">
  <div class="pl-container">
    <nav class="pd-crumbs" aria-label="Breadcrumb">
      <ol>
        <li><a href="{{ route('home') }}">Home</a></li>
        @if ($category)<li><a href="{{ route('categories.show', $category->slug) }}">{{ $category->name }}</a></li>@endif
        <li aria-current="page">{{ $p->name }}</li>
      </ol>
    </nav>

    <div class="pd-layout">
      <div class="pd-media">
        @if ($first)
        <div class="pl-gallery" data-pl-gallery>
          <figure class="pl-gallery__main">
            <img data-pl-gallery-main @class(['is-cutout' => $first['cutout']]) src="{{ asset($first['img']->src) }}" srcset="{{ $withAssets($first['img']->srcset) }}" sizes="(max-width: 1023px) 100vw, 52vw" width="{{ $first['img']->width }}" height="{{ $first['img']->height }}" alt="{{ $first['img']->alt }}" fetchpriority="high">
            <figcaption class="pl-gallery__caption"><span data-pl-gallery-label>{{ $first['label'] }}</span><span data-pl-gallery-count aria-live="polite">1 / {{ count($shots) }}</span></figcaption>
          </figure>
          <ul class="pl-gallery__thumbs" aria-label="Images of this piece">
            @foreach ($shots as $shot)
            <li><button class="pl-gallery__thumb" type="button" @if ($loop->first) aria-current="true" @endif data-label="{{ $shot['label'] }}" data-full="{{ asset($shot['img']->src) }}" data-srcset="{{ $withAssets($shot['img']->srcset) }}" data-alt="{{ $shot['img']->alt }}" @if ($shot['cutout']) data-cutout @endif><img @class(['is-cutout' => $shot['cutout']]) src="{{ $smallest($shot['img']) }}" width="64" height="64" alt="" loading="lazy" decoding="async"><span class="pl-sr">Show {{ strtolower($shot['label']) }}</span></button></li>
            @endforeach
          </ul>
        </div>
        @if ($hasStyled)<p class="pd-note">Styled images show the piece on a dress form in our room. The photos are of this exact piece, with the background removed. Judge its condition from the photos.</p>@endif
        @else
        <p class="pd-note"><span class="pl-card__price--missing">No images yet</span></p>
        @endif
      </div>

      <div class="pd-info">
        <p class="pl-data">@if ($p->archive ?? false)Archive {{ $p->brand }}@else{{ $p->brand }}@endif</p>
        <h1 class="pl-h1 pd-name">{{ $p->name }}, <i>{{ strtolower($p->colour) }}</i></h1>
        <p class="pd-price">@if ($sold)Sold @elseif (is_null($p->price))<span class="pl-card__price--missing">Price not set</span>@else EGP {{ number_format($p->price) }}@endif</p>

        <div class="pd-grade">
          @if ($p->grade_name)<span class="pl-badge">{{ $p->grade }}</span><span><b>{{ $p->grade_name }}.</b> {{ $p->grade_note }}</span>
          @else<span class="pl-badge pl-badge--missing">Grade not set</span>@endif
        </div>

        <dl class="pl-feature__tag pd-tag">
          <dt>Size</dt><dd>{{ $p->size }}@if ($p->size_note) ({{ $p->size_note }})@endif</dd>
          <dt>Colour</dt><dd>{{ $p->colour }}</dd>
          <dt>Qty</dt><dd>@if ($sold)None left @elseif ($p->stock === 1)1 of 1 <span class="pl-seal"></span>@else{{ $p->stock }} available @endif</dd>
        </dl>

        {{-- Laravel posts this to the bag. Until the bag exists, the static build ($static) stops it and says so (see the end of the file). --}}
        <form class="pd-buy" method="post" action="{{ route('bag.add') }}" data-pl-bag>
          {!! csrf_field() !!}
          <input type="hidden" name="product" value="{{ $p->id }}">
          @if ($sold)
          <button class="pl-btn pl-btn--block" type="button" disabled>Sold</button>
          @else
          <button class="pl-btn pl-btn--block pl-btn--swap" type="submit"><span class="pl-btn__label">Add to bag</span><span class="pl-btn__done" aria-hidden="true">Added <span class="pl-seal"></span></span></button>
          @endif
          <button class="pl-wish" type="button" data-pl-toggle data-pl-save="{{ $p->slug }}" aria-pressed="false" aria-label="Save {{ $p->brand }} {{ $p->name }} to wishlist"><x-pl.icon name="wishlist" /></button>
          <p class="pl-help pd-buy__help" data-pl-bag-help aria-live="polite"></p>
        </form>

        <div class="pd-more">
          <details open>
            <summary>Condition</summary>
            <dl class="pd-rows">
              <dt>Grade</dt><dd>@if ($p->grade_name){{ $p->grade_name }} ({{ $p->grade }})@else<span class="pl-card__price--missing">Not set</span>@endif</dd>
              <dt>Notes</dt><dd>@if ($p->condition_notes ?? null){{ $p->condition_notes }}@else<span class="pl-card__price--missing">Not added yet</span>@endif</dd>
            </dl>
          </details>
          <details>
            <summary>Size and measurements</summary>
            <dl class="pd-rows">
              <dt>Label</dt><dd>{{ $p->size }}@if ($p->size_note) ({{ $p->size_note }})@endif</dd>
              <dt>Measured flat</dt><dd>@if ($p->measurements ?? null){{ $p->measurements }}@else<span class="pl-card__price--missing">Not measured yet</span>@endif</dd>
            </dl>
          </details>
          <details>
            <summary>Fabric</summary>
            <dl class="pd-rows">
              <dt>Composition</dt><dd>@if ($p->fabric){{ $p->fabric }}@else<span class="pl-card__price--missing">Not added yet</span>@endif</dd>
              <dt>Source</dt><dd>@switch ($p->fabric_source ?? null)@case ('label')Copied from the care label @break @case ('listing')From the seller's listing; care label not yet checked @break @default<span class="pl-card__price--missing">Not recorded</span>@endswitch</dd>
            </dl>
          </details>
          <details>
            <summary>Exchanges</summary>
            <p class="pl-small">Exchange within 7 days of delivery.</p>
          </details>
        </div>
      </div>
    </div>

    @if ($more->isNotEmpty())
    <section class="pd-related" aria-labelledby="more-title">
      <h2 class="pl-h2" id="more-title">More pieces</h2>
      <div class="pl-products">
        @foreach ($more as $other)<x-pl.product-card :product="$other" />@endforeach
      </div>
    </section>
    @endif
  </div>
</main>
@include('home.footer')
@endsection

@push('scripts')
<script src="{{ asset('js/pliette.js') }}" defer></script>
@if ($static ?? false)
{{-- static build only: no bag exists yet, so say so instead of posting --}}
<script>document.addEventListener('submit',function(e){var f=e.target.closest('[data-pl-bag]');if(!f)return;e.preventDefault();f.querySelector('[data-pl-bag-help]').textContent='The bag is not open yet. Nothing was added.';});</script>
@endif
@endpush
