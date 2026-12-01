{{--
  Finder results. Every listed piece is rendered once, hidden; home.js shows the ones whose data
  attributes match the answers ($by names the fields compared). The live site can drop this list
  and link to the filtered shop instead.
--}}
<div class="hm-matches" data-hm-matches data-by="{{ $by }}">
  <p class="pl-text" data-hm-match-count aria-live="polite"></p>
  <ul class="hm-matches__list">
    @foreach ($products->where('stock', '>', 0) as $product)
    @php
        $price = $product->price;
        $band = is_null($price) ? '' : ($price <= $bandLimits['low'] ? 'low' : ($price <= $bandLimits['mid'] ? 'mid' : 'high'));
    @endphp
    <li data-kind="{{ $product->category }}" data-size="{{ $product->size_letter }}" data-budget="{{ $band }}" hidden><x-pl.product-card :product="$product" sizes="160px" /></li>
    @endforeach
  </ul>
  <a class="hm-link" href="{{ route('shop') }}" data-hm-shop-link>Open the shop with these answers <x-pl.icon name="arrow" /></a>
</div>
