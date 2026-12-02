{{--
  Shop, laid out as an archive: every piece listed once, each with its catalogue number.
  Filters cover only what the catalogue records (kind, size, price band) plus a sort. The form is a plain GET
  to this page with the same names the homepage finders send (kind, size, budget), so a finder opens the shop
  already filtered. In Laravel the controller filters and orders; the static build renders every piece and
  shop.js filters them in the page ($static).
  Data: $products (filtered and ordered by the controller), $categories, $bands and $sizes (value => label),
  $filters: the request's kind, size, budget and sort, plus 'unused' (finder answers the catalogue does not record).
  $allProducts: every piece, for the option counts (falls back to $products, which would count the filtered list).
--}}
@extends('layouts.site')

@php
    $f = ($filters ?? []) + ['kind' => 'any', 'size' => 'any', 'budget' => 'any', 'sort' => 'new', 'unused' => []];
    $all = $allProducts ?? $products;   // option counts are for the whole shop, not the filtered list
    $count = fn ($key, $value) => $all->where($key, $value)->count();
    $kindCat = $f['kind'] === 'any' ? null : $categories->firstWhere('slug', $f['kind']);
    $unknownKind = $f['kind'] !== 'any' && !$kindCat;   // e.g. a gift kind the shop has no drawer for
    $kindName = $kindCat->name ?? ($unknownKind ? ucfirst($f['kind']) : null);
    $allName = __('Every piece');
    $n = $products->count();
    $slots = ['a', 'b', 'c', 'd'];   // the editorial rhythm repeats every four pieces
@endphp

@push('styles')
<link rel="stylesheet" href="{{ asset('css/shop.css') }}">
@endpush

@if ($static ?? false)
@push('head')
{{-- with motion allowed, the pieces wait folded until shop.js unfolds them (1.5 s at most, so nothing stays hidden if the script fails) --}}
<script>(function(){if(matchMedia('(prefers-reduced-motion: reduce)').matches)return;var d=document.documentElement;d.classList.add('sh-enter');setTimeout(function(){d.classList.remove('sh-enter')},1500)})();</script>
@endpush
@endif

@section('body')
@include('home.top-bar', ['barDark' => false, 'current' => 'shop'])
<main id="top" tabindex="-1" class="sh">
  <div class="pl-container">
    <header class="pl-pagehead">
      <h1 class="pl-pagehead__title" data-sh-title data-default="{{ $allName }}">{{ $kindName ?? $allName }}</h1>
      {{-- the brand's fold: one rule, turned up once at 22 degrees --}}
      <x-pl.fold />
      <p class="pl-pagehead__lede"><span class="pl-pagehead__n" data-sh-count aria-live="polite">{{ trans_choice('{0} No pieces|{1} 1 piece|[2,*] :count pieces', $n) }}</span><span data-sh-tail @if ($n === 0) hidden @endif>{{ __(', each listed once. When one sells, it stays here, marked sold.') }}</span></p>
    </header>

    <form class="sh-bar" id="sh-form" method="get" action="{{ route('shop') }}" data-sh-form>
      <fieldset class="sh-drawers">
        <legend class="pl-sr">{{ __('Kind') }}</legend>
        <div class="sh-drawers__row" data-sh-drawers>
          <label class="sh-drawer"><input class="pl-sr" type="radio" name="kind" value="any" @checked($f['kind'] === 'any' || $unknownKind)><span class="sh-drawer__name">{{ __('All') }}</span><sup class="sh-drawer__n">{{ $all->count() }}</sup></label>
          @foreach ($categories as $cat)
          {{-- block form only: Blade cannot mix the inline and block forms of its php directive in one view --}}
          @php $c = $count('category', $cat->slug); @endphp
          <label @class(['sh-drawer', 'is-empty' => $c === 0])><input class="pl-sr" type="radio" name="kind" value="{{ $cat->slug }}" data-label="{{ $cat->name }}" @checked($f['kind'] === $cat->slug)><span class="sh-drawer__name">{{ $cat->name }}</span><sup class="sh-drawer__n">{{ $c }}</sup></label>
          @endforeach
        </div>
      </fieldset>

      <div class="sh-refine">
        <label class="sh-pick"><span class="sh-pick__label">{{ __('Size') }}</span>
          <select name="size" data-sh-select>
            <option value="any" @selected($f['size'] === 'any')>{{ __('Any') }}</option>
            @foreach ($sizes as $value => $label)<option value="{{ $value }}" @selected($f['size'] === $value)>{{ $label }} ({{ $count('size_letter', $value) }})</option>@endforeach
          </select>
        </label>
        <label class="sh-pick"><span class="sh-pick__label">{{ __('Price') }}</span>
          <select name="budget" data-sh-select>
            <option value="any" @selected($f['budget'] === 'any')>{{ __('Any') }}</option>
            @foreach ($bands as $value => $label)<option value="{{ $value }}" @selected($f['budget'] === $value)>{{ $label }} ({{ $count('band', $value) }})</option>@endforeach
          </select>
        </label>
        <label class="sh-pick sh-pick--sort"><span class="sh-pick__label">{{ __('Sort') }}</span>
          <select name="sort" data-sh-sort>
            <option value="new" @selected($f['sort'] === 'new')>{{ __('Newest first') }}</option>
            <option value="price-asc" @selected($f['sort'] === 'price-asc')>{{ __('Price, low to high') }}</option>
            <option value="price-desc" @selected($f['sort'] === 'price-desc')>{{ __('Price, high to low') }}</option>
          </select>
        </label>
        <div class="sh-me" data-fit-bar hidden>
          <span class="sh-pick__label" id="sh-me-label">{{ __('My size') }}</span>
          <button class="sh-me__set" type="button" data-fit-open aria-haspopup="dialog" aria-labelledby="sh-me-label sh-me-current"><span id="sh-me-current" data-fit-current>{{ __('Not set') }}</span></button>
          <button class="sh-me__only" type="button" data-fit-only hidden>{{ __('Only my size') }}</button>
        </div>
        <button class="pl-btn" type="submit" data-sh-apply>{{ __('Show pieces') }}</button>
      </div>
    </form>

    <p class="sh-note" data-sh-unused @if (empty($f['unused']) && !$unknownKind) hidden @endif>@if ($unknownKind){{ __('The shop has no ":kind" pieces right now.', ['kind' => $f['kind']]) }} @endif @if (!empty($f['unused'])){{ __('Your answers for :what are not used to match pieces yet. Kind, size and price are.', ['what' => implode(__(' and '), array_map('__', $f['unused']))]) }}@endif</p>

    <ol class="sh-archive" data-sh-grid aria-label="{{ __('Pieces') }}" @if ($products->isEmpty()) hidden @endif>
      @foreach ($products as $p)
      @php
          $front = $p->images->front;
          $back = $p->images->back ?? null;
          $srcset = fn ($img) => preg_replace_callback('/(\S+\.webp)/', fn ($m) => asset($m[1]), $img->srcset);
          $sold = $p->stock < 1;
          $sizesAttr = $loop->index % 4 === 0 ? '(max-width: 767px) 100vw, 56vw' : '(max-width: 767px) 100vw, 34vw';
      @endphp
      <li @class(['sh-piece', 'sh-piece--' . $slots[$loop->index % 4], 'is-sold' => $sold]) data-kind="{{ $p->category }}" data-size="{{ $p->size_letter }}" data-budget="{{ $p->band }}" data-price="{{ $p->price }}" data-new="{{ $p->id }}">
        <article class="sh-piece__inner">
          <div class="sh-piece__media">
            <img class="sh-piece__img" src="{{ asset($front->src) }}" srcset="{{ $srcset($front) }}" sizes="{{ $sizesAttr }}" width="{{ $front->width }}" height="{{ $front->height }}" alt="{{ $front->alt }}" @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif decoding="async">
            @if ($back)
            {{-- the back, folded away behind a 22° line; hover or keyboard focus unfolds it --}}
            <img class="sh-piece__img sh-piece__back" src="{{ asset($back->src) }}" srcset="{{ $srcset($back) }}" sizes="{{ $sizesAttr }}" width="{{ $back->width }}" height="{{ $back->height }}" alt="" loading="lazy" decoding="async">
            <span class="sh-piece__line" aria-hidden="true"></span>
            @endif
            @if ($front->styled ?? false)<span class="pl-media-note">{{ __('Styled image') }}</span>@endif
            <span class="sh-piece__grade">@if ($p->grade_name){{ $p->grade }}@else<span class="sh-flag">{{ __('Grade not set') }}</span>@endif</span>
          </div>
          <div class="sh-piece__tag">
            <p class="sh-piece__no"><span>{{ __('No. :n', ['n' => str_pad($p->id, 2, '0', STR_PAD_LEFT)]) }}</span>@if (!$sold && $p->stock === 1)<span class="sh-piece__one">{{ __('1 of 1') }} <span class="pl-seal"></span></span>@endif<span class="sh-piece__fit" data-fit-badge data-fit-letter="{{ $p->size_letter }}" data-fit-label="{{ $p->size }}" @if ($p->fit->waist_cm ?? null) data-fit-waist="{{ $p->fit->waist_cm[0] }}-{{ $p->fit->waist_cm[1] }}" @endif data-tone="none" hidden></span></p>
            <p class="sh-piece__brand">@if ($p->archive ?? false){{ __('Archive :brand', ['brand' => $p->brand]) }}@else{{ $p->brand }}@endif</p>
            <h2 class="sh-piece__name"><a href="{{ route('products.show', $p->slug) }}">{{ $p->name }}{{ __(', ') }}<i>{{ mb_strtolower($p->colour) }}</i></a></h2>
            <p class="sh-piece__meta">{{ __('Size') }} <bdi dir="ltr">{{ $p->size }}@if ($p->size_note) <span>({{ $p->size_note }})</span>@endif</bdi> · @if ($p->grade_name){{ $p->grade_name }}@else<span class="sh-flag">{{ __('condition not set') }}</span>@endif</p>
            <p class="sh-piece__price">@if ($sold){{ __('Sold') }} @elseif (is_null($p->price))<span class="sh-flag">{{ __('Price not set') }}</span>@else {{ __('EGP :price', ['price' => number_format($p->price)]) }}@endif</p>
            @unless ($sold)
            <button class="pl-wish sh-piece__wish" type="button" data-pl-toggle data-pl-save="{{ $p->slug }}" aria-pressed="false" aria-label="{{ __('Save :brand :name to wishlist', ['brand' => $p->brand, 'name' => $p->name]) }}"><x-pl.icon name="wishlist" /></button>
            @endunless
          </div>
        </article>
      </li>
      @endforeach
    </ol>

    <div class="sh-empty" data-sh-empty @if ($products->isNotEmpty()) hidden @endif>
      <p class="sh-empty__title">{{ __('Nothing here yet.') }}</p>
      <p class="pl-text">{{ __('Each piece is listed once, and new pieces arrive as we find them. Widen the filters, or see every piece.') }}</p>
      <a class="pl-btn pl-btn--secondary" href="{{ route('shop') }}" data-sh-clear>{{ __('See every piece') }}</a>
    </div>
  </div>
</main>
@include('home.footer')
<x-pl.my-size />
@endsection

@push('scripts')
<script src="{{ asset('js/pliette.js') }}" defer></script>
<script src="{{ asset('js/fit.js') }}" defer></script>
@if ($static ?? false)
<script src="{{ asset('js/shop.js') }}" defer></script>
@endif
@endpush
