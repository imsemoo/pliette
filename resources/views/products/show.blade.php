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
    $shot = fn ($img, $view, $cutout = false) => ['img' => $img, 'styled' => $img->styled ?? false, 'cutout' => $cutout,
        'label' => __(($img->styled ?? false) ? 'Styled image · :view' : 'Photo · :view', ['view' => __($img->label ?? $view)])];
    foreach (['front' => 'Front', 'back' => 'Back'] as $side => $view) {
        if ($img = $p->images->{$side} ?? null) $shots[] = $shot($img, $view);
    }
    foreach (['front' => 'Front', 'back' => 'Back'] as $side => $view) {
        if ($img = $p->images->real->{$side} ?? null) $shots[] = $shot($img, $view, true);
    }
    foreach ($p->images->extra ?? [] as $img) $shots[] = $shot($img, 'Detail');   // further photographs of the piece (side, detail, label)
    $first = $shots[0] ?? null;
    $hasStyled = collect($shots)->contains('styled', true);
    $name = $p->name . __(', ') . mb_strtolower($p->colour);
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
    <nav class="pd-crumbs" aria-label="{{ __('Breadcrumb') }}">
      <ol>
        <li><a href="{{ route('home') }}">{{ __('Home') }}</a></li>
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
          <ul class="pl-gallery__thumbs" aria-label="{{ __('Images of this piece') }}">
            @foreach ($shots as $shot)
            <li><button class="pl-gallery__thumb" type="button" @if ($loop->first) aria-current="true" @endif data-label="{{ $shot['label'] }}" data-full="{{ asset($shot['img']->src) }}" data-srcset="{{ $withAssets($shot['img']->srcset) }}" data-alt="{{ $shot['img']->alt }}" @if ($shot['cutout']) data-cutout @endif><img @class(['is-cutout' => $shot['cutout']]) src="{{ $smallest($shot['img']) }}" width="64" height="64" alt="" loading="lazy" decoding="async"><span class="pl-sr">{{ __('Show :what', ['what' => mb_strtolower($shot['label'])]) }}</span></button></li>
            @endforeach
          </ul>
        </div>
        @if ($hasStyled)<p class="pd-note">{{ collect($shots)->contains('cutout', true)
            ? __('Styled images show the piece on a dress form in our room. The photos are of this exact piece, with the background removed. Judge its condition from the photos.')
            : __('Styled images show the piece on a dress form in our room. The photos are of this exact piece. Judge its condition from the photos.') }}</p>@endif
        @else
        <p class="pd-note"><span class="pl-card__price--missing">{{ __('No images yet') }}</span></p>
        @endif
      </div>

      <div class="pd-info">
        <p class="pl-data">@if ($p->archive ?? false){{ __('Archive :brand', ['brand' => $p->brand]) }}@else{{ $p->brand }}@endif</p>
        <h1 class="pl-h1 pd-name">{{ $p->name }}{{ __(', ') }}<i>{{ mb_strtolower($p->colour) }}</i></h1>
        <p class="pd-price">@if ($sold){{ __('Sold') }} @elseif (is_null($p->price))<span class="pl-card__price--missing">{{ __('Price not set') }}</span>@else {{ __('EGP :price', ['price' => number_format($p->price)]) }}@endif</p>

        <div class="pd-grade">
          @if ($p->grade_name)<span class="pl-badge">{{ $p->grade }}</span><span><b>{{ $p->grade_name }}.</b> {{ $p->grade_note }}</span>
          @else<span class="pl-badge pl-badge--missing">{{ __('Grade not set') }}</span>@endif
        </div>

        <dl class="pl-feature__tag pd-tag">
          <dt>{{ __('Size') }}</dt><dd><bdi dir="ltr">{{ $p->size }}@if ($p->size_note) ({{ $p->size_note }})@endif</bdi></dd>
          <dt>{{ __('Colour') }}</dt><dd>{{ $p->colour }}</dd>
          @if ($p->details ?? null)<dt>{{ __('Details') }}</dt><dd>{{ $p->details }}</dd>@endif
          @if (property_exists($p, 'includes'))<dt>{{ __('Comes with') }}</dt><dd>@if ($p->includes){{ $p->includes }}@else<span class="pl-card__price--missing">{{ __('Not confirmed') }}</span>@endif</dd>@endif
          <dt>{{ __('Qty') }}</dt><dd>@if ($sold){{ __('None left') }} @elseif ($p->stock === 1){{ __('1 of 1') }} <span class="pl-seal"></span>@else{{ __(':n available', ['n' => $p->stock]) }} @endif</dd>
        </dl>

        {{-- Fit check (fit.js): compares the label, and a measured waist where there is one, with the visitor's saved size --}}
        @php
            $waist = $p->fit->waist_cm ?? null;
        @endphp
        <div class="pd-fit" data-fit-check data-fit-letter="{{ $p->size_letter }}" data-fit-label="{{ $p->size }}@if ($p->size_note) ({{ $p->size_note }})@endif" @if ($waist) data-fit-waist="{{ $waist[0] }}-{{ $waist[1] }}" @if (($p->measurements_source ?? null) === 'listing') data-fit-waist-source="listing" @endif @endif @if (preg_match('/cup\s+([^,)]+)/i', $p->size_note ?? '', $cupMatch)) data-fit-cup="{{ trim($cupMatch[1]) }}" @endif data-tone="unset" hidden>
          <p class="pd-fit__text" data-fit-text aria-live="polite"></p>
          <button class="pl-btn pl-btn--quiet pd-fit__btn" type="button" data-fit-open aria-haspopup="dialog">{{ __('Set my size') }}</button>
          <p class="pd-fit__note">{{ __('A guide from the label and its measurements, not a promise of fit.') }}</p>
        </div>

        {{-- Laravel posts this to the bag. The static build ($static) keeps the bag in this browser instead (see the end of the file). --}}
        <form class="pd-buy" method="{{ ($static ?? false) ? 'get' : 'post' }}" action="{{ route('bag.add') }}" data-pl-bag="{{ $p->slug }}">
          {!! csrf_field() !!}
          <input type="hidden" name="product" value="{{ $p->id }}">
          @if ($sold)
          <button class="pl-btn pl-btn--block" type="button" disabled>{{ __('Sold') }}</button>
          @else
          <button class="pl-btn pl-btn--block pl-btn--swap" type="submit"><span class="pl-btn__label">{{ __('Add to bag') }}</span><span class="pl-btn__done" aria-hidden="true">{{ __('Added') }} <span class="pl-seal"></span></span></button>
          @endif
          <button class="pl-wish" type="button" data-pl-toggle data-pl-save="{{ $p->slug }}" aria-pressed="false" aria-label="{{ __('Save :brand :name to wishlist', ['brand' => $p->brand, 'name' => $p->name]) }}"><x-pl.icon name="wishlist" /></button>
          <p class="pl-help pd-buy__help" data-pl-bag-help aria-live="polite"></p>
        </form>

        <div class="pd-more">
          <details open>
            <summary>{{ __('Condition') }}</summary>
            <dl class="pd-rows">
              <dt>{{ __('Grade') }}</dt><dd>@if ($p->grade_name){{ $p->grade_name }} ({{ $p->grade }})@else<span class="pl-card__price--missing">{{ __('Not set') }}</span>@endif</dd>
              <dt>{{ __('Notes') }}</dt><dd>@if ($p->condition_notes ?? null){{ $p->condition_notes }}@else<span class="pl-card__price--missing">{{ __('Not added yet') }}</span>@endif</dd>
            </dl>
          </details>
          <details>
            <summary>{{ __('Size and measurements') }}</summary>
            <dl class="pd-rows">
              <dt>{{ __('Label') }}</dt><dd><bdi dir="ltr">{{ $p->size }}@if ($p->size_note) ({{ $p->size_note }})@endif</bdi></dd>
              <dt>{{ __('Measurements') }}</dt><dd>@if ($p->measurements ?? null){{ $p->measurements }}@if (($p->measurements_source ?? null) === 'listing') <span class="pd-source">{{ __("(from the seller's listing; not yet measured by us)") }}</span>@endif @else<span class="pl-card__price--missing">{{ __('Not measured yet') }}</span>@endif</dd>
            </dl>
          </details>
          <details>
            <summary>{{ __('Fabric') }}</summary>
            <dl class="pd-rows">
              <dt>{{ __('Composition') }}</dt><dd>@if ($p->fabric){{ $p->fabric }}@else<span class="pl-card__price--missing">{{ __('Not added yet') }}</span>@endif</dd>
              <dt>{{ __('Source') }}</dt><dd>@switch ($p->fabric_source ?? null)@case ('label'){{ __('Copied from the care label') }} @break @case ('listing'){{ __("From the seller's listing; care label not yet checked") }} @break @default<span class="pl-card__price--missing">{{ __('Not recorded') }}</span>@endswitch</dd>
            </dl>
          </details>
          <details>
            <summary>{{ __('Exchanges') }}</summary>
            <p class="pl-small">{{ __('Exchange within 7 days of delivery.') }}</p>
          </details>
        </div>
      </div>
    </div>

    @if ($more->isNotEmpty())
    <section class="pd-related" aria-labelledby="more-title">
      <h2 class="pl-h2" id="more-title">{{ __('More pieces') }}</h2>
      <div class="pl-products">
        @foreach ($more as $other)<x-pl.product-card :product="$other" />@endforeach
      </div>
    </section>
    @endif
  </div>
</main>
@include('home.footer')
<x-pl.my-size />
@endsection

@push('scripts')
<script src="{{ asset('js/pliette.js') }}" defer></script>
<script src="{{ asset('js/fit.js') }}" defer></script>
@if ($static ?? false)
{{-- static build only: the bag lives in this browser (pliette.js), so add the piece there instead of posting --}}
<script>
document.addEventListener('submit', function (e) {
  var f = e.target.closest('[data-pl-bag]');
  if (!f || !window.plBag) return;
  e.preventDefault();
  var slug = f.getAttribute('data-pl-bag'), bag = plBag.get(), help = f.querySelector('[data-pl-bag-help]');
  if (bag.indexOf(slug) > -1) { help.textContent = plT('Already in your bag.'); return; }
  bag.push(slug); plBag.set(bag);
  plDone(f.querySelector('[type="submit"]'));
  help.textContent = plT('Added to your bag. It is not held for you: checkout is not open yet.');
});
</script>
@endif
@endpush
