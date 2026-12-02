{{-- 11 Footer --}}
<div class="pl-container">
  <footer class="pl-footer">
    <div class="pl-footer__cols">
      <div class="pl-footer__brand"><div class="pl-footer__logo"><x-pl.logo file="pliette-wordmark-primary" suffix="foot" /></div><p class="pl-small">{{ __('Found once. Folded with care. Every piece is chosen by hand and described honestly.') }}</p></div>
      <nav aria-label="{{ __('Shop') }}"><p class="pl-data">{{ __('Shop') }}</p><ul class="pl-footer__list"><li><a href="{{ route('shop') }}">{{ __('New arrivals') }}</a></li><li><a href="{{ route('categories.index') }}">{{ __('Categories') }}</a></li><li><a href="{{ route('edits.index') }}">{{ __('The edits') }}</a></li><li><a href="{{ route('one-of-one') }}">{{ __('One of a kind') }}</a></li><li><a href="{{ route('gift') }}">{{ __('Gift finder') }}</a></li></ul></nav>
      <nav aria-label="{{ __('Help') }}"><p class="pl-data">{{ __('Help') }}</p><ul class="pl-footer__list"><li><a href="{{ route('help.condition') }}">{{ __('Condition guide') }}</a></li><li><a href="{{ route('help.size') }}">{{ __('Size guide') }}</a></li>{{-- Shipping: no link until the shipping terms are decided (route help.shipping) --}}<li><a href="{{ route('help.exchanges') }}">{{ __('Exchanges') }}</a></li></ul></nav>
      <nav aria-label="{{ __('About') }}"><p class="pl-data">{{ __('About') }}</p><ul class="pl-footer__list"><li><a href="{{ route('story') }}">{{ __('Our story') }}</a></li><li><a href="{{ route('contact') }}">{{ __('Contact') }}</a></li><li>@if (app()->getLocale() === 'ar')<a href="{{ route('locale', 'en') }}" lang="en" hreflang="en">English</a>@else<a href="{{ route('locale', 'ar') }}" lang="ar" hreflang="ar">العربية</a>@endif</li></ul></nav>
    </div>
    <div class="pl-footer__base"><span class="pl-data">© Pliette</span><span class="pl-data">{{ __('Cairo, Egypt') }}</span></div>
  </footer>
</div>
