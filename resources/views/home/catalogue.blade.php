{{-- 02 New arrivals, 03 Categories, 04 The edits, 05 One of a kind: the sections built from catalogue data. --}}
@php($inStock = $products->where('stock', '>', 0))
@php($count = fn ($n) => trans_choice('{0} None yet|{1} 1 piece|[2,*] :count pieces', $n))

<section class="hm-section" id="new" aria-labelledby="new-title">
  <div class="pl-container">
    <x-pl.section-head id="new-title" :title="__('New arrivals')" :link="route('shop')" :link-label="__('All new arrivals')">{{ __('The newest pieces, listed once. Every piece shows its brand, size, condition and how many exist.') }}</x-pl.section-head>
    @if ($products->isEmpty())
    <p class="pl-text">{{ __('New pieces appear here as soon as they are listed.') }}</p>
    @elseif ($products->count() < 3)
    @foreach ($products as $product)<x-pl.product-feature :product="$product" />@endforeach
    @else
    <div class="pl-products">
      @foreach ($products as $product)<x-pl.product-card :product="$product" />@endforeach
    </div>
    @endif
  </div>
</section>

<section class="hm-section" id="categories" aria-labelledby="cat-title">
  <div class="pl-container hm-cats">
    <div class="hm-cats__intro"><div class="hm-rule"></div><h2 class="hm-head__title" id="cat-title">{{ __('Find it by kind') }}</h2><p class="hm-head__text">{{ __('Six drawers. Open one to see every piece in it, newest first.') }}</p></div>
    <ul class="hm-cats__list">
      @foreach ($categories as $cat)
      <li><a @class(['hm-cat', 'is-empty' => $cat->count === 0]) href="{{ route('categories.show', $cat->slug) }}"><span class="hm-cat__name">{{ $cat->name }}</span><span class="hm-cat__desc">{{ $cat->description }}</span><span class="hm-cat__end"><span class="pl-data">{{ $count($cat->count) }}</span><x-pl.icon name="arrow" /></span></a></li>
      @endforeach
    </ul>
  </div>
</section>

<section class="hm-section" id="edits" aria-labelledby="edits-title">
  <div class="pl-container">
    <x-pl.section-head id="edits-title" :title="__('The edits')" :link="route('edits.index')" :link-label="__('All edits')">{{ __('Small groups of pieces chosen around one idea. They change as pieces arrive and sell.') }}</x-pl.section-head>
    <ul class="hm-edits">
      @foreach ($edits as $edit)
      <li><a class="pl-collection" href="{{ route('edits.show', $edit->slug) }}"><div class="pl-collection__media"><div class="hm-cover hm-cover--{{ $edit->slug }}"><span class="hm-cover__kind">{{ __('Edit') }}</span><span class="hm-cover__word">{{ $edit->word }}</span></div><span @class(['pl-card__corner', 'pl-card__corner--soft' => $edit->accent])></span></div><div class="pl-collection__row"><span class="pl-collection__title">{{ $edit->title }}</span><span class="pl-data">{{ $count($edit->count) }}</span></div></a></li>
      @endforeach
    </ul>
  </div>
</section>

<section class="hm-section hm-one" id="one" aria-labelledby="one-title">
  <div class="pl-container hm-one__in">
    <p class="hm-one__num" aria-hidden="true">{!! __('1 <i>of</i> 1') !!}</p>
    <div class="hm-one__copy">
      <p class="pl-data">{{ __('One of a kind') }}</p>
      <h2 class="pl-h1" id="one-title">{!! __('When there is one, <i>we say one.</i>') !!}</h2>
      <p class="pl-text">{{ __('Most of what we find comes as a single piece in a single size. We do not restock, and we do not invent urgency.') }}</p>
      <ul class="hm-one__rules">
        <li><span class="pl-seal"></span><span>{{ __('The 1 of 1 mark appears only when exactly one piece exists.') }}</span></li>
        <li><span class="pl-seal"></span><span>{{ __('If we hold more than one, the card shows the real number.') }}</span></li>
        <li><span class="pl-seal"></span><span>{{ __('Sold pieces stay visible and are marked as sold.') }}</span></li>
      </ul>
      <a class="pl-btn pl-btn--on-brand" href="{{ route('one-of-one') }}">{{ __('See single pieces') }} <span class="hm-one__n">({{ $inStock->where('stock', 1)->count() }})</span></a>
    </div>
  </div>
</section>
