{{-- 11 Footer --}}
<div class="pl-container">
  <footer class="pl-footer">
    <div class="pl-footer__cols">
      <div class="pl-footer__brand"><div class="pl-footer__logo"><x-pl.logo file="pliette-wordmark-primary" suffix="foot" /></div><p class="pl-small">Found once. Folded with care. Every piece is chosen by hand and described honestly.</p></div>
      <nav aria-label="Shop"><p class="pl-data">Shop</p><ul class="pl-footer__list"><li><a href="{{ route('shop') }}">New arrivals</a></li><li><a href="{{ route('categories.index') }}">Categories</a></li><li><a href="{{ route('edits.index') }}">The edits</a></li><li><a href="{{ route('one-of-one') }}">One of a kind</a></li><li><a href="{{ route('gift') }}">Gift finder</a></li></ul></nav>
      <nav aria-label="Help"><p class="pl-data">Help</p><ul class="pl-footer__list"><li><a href="{{ route('help.condition') }}">Condition guide</a></li><li><a href="{{ route('help.size') }}">Size guide</a></li><li><a href="{{ route('help.shipping') }}">Shipping</a></li><li><a href="{{ route('help.exchanges') }}">Exchanges</a></li></ul></nav>
      <nav aria-label="About"><p class="pl-data">About</p><ul class="pl-footer__list"><li><a href="{{ route('story') }}">Our story</a></li><li><a href="{{ route('contact') }}">Contact</a></li><li><a href="{{ route('locale', 'ar') }}" lang="ar" hreflang="ar">العربية</a></li></ul></nav>
    </div>
    <div class="pl-footer__base"><span class="pl-data">© Pliette</span><span class="pl-data">Cairo, Egypt</span></div>
  </footer>
</div>
