{{-- Strip and main navigation. On the homepage it starts light-on-dark over the room (is-dark) and turns linen once the page covers it;
     other pages pass barDark = false and get the linen bar from the start. --}}
@php($barDark = $barDark ?? true)
@php($current = $current ?? null)   {{-- route name of the page being shown, marked aria-current --}}
@php($links = ['shop' => __('New arrivals'), 'categories.index' => __('Categories'), 'edits.index' => __('The edits'), 'one-of-one' => __('One of a kind'), 'gift' => __('Gift finder')])
<header @class(['hm-top', 'is-dark' => $barDark]) @if ($barDark) data-room-bar @endif>
  <p class="pl-strip">{{ __('Every piece is one of one') }}</p>
  <div class="pl-container">
    <nav class="pl-nav" aria-label="{{ __('Main') }}">
      <a class="pl-nav__logo" href="{{ route('home') }}" aria-label="{{ __('Pliette home') }}"><span class="lg-light"><x-pl.logo file="pliette-wordmark-primary" suffix="nav" /></span><span class="lg-dark"><x-pl.logo file="pliette-wordmark-reversed" suffix="nav-dark" /></span></a>
      <ul class="pl-nav__links">
        @foreach ($links as $name => $label)<li><a class="pl-nav__link" href="{{ route($name) }}" @if ($current === $name) aria-current="page" @endif>{{ $label }}</a></li>@endforeach
      </ul>
      <div class="pl-nav__actions">
        <a class="pl-icon-btn" href="{{ route('search') }}" aria-label="{{ __('Search') }}"><x-pl.icon name="search" /></a>
        <a class="pl-icon-btn" href="{{ route('wishlist') }}" aria-label="{{ __('Wishlist') }}" data-pl-saved-link><x-pl.icon name="wishlist" /><span class="pl-count" data-pl-saved-count hidden></span></a>
        <a class="pl-icon-btn" href="{{ route('bag') }}" aria-label="{{ __('Bag') }}" data-pl-bag-link><x-pl.icon name="bag" /><span class="pl-count" data-pl-bag-count hidden></span></a>
        <button class="pl-icon-btn pl-nav__toggle" type="button" data-pl-menu-button aria-expanded="false" aria-controls="menu" aria-label="{{ __('Open menu') }}" data-label-open="{{ __('Open menu') }}" data-label-close="{{ __('Close menu') }}"><x-pl.icon name="menu" /></button>
      </div>
      <ul class="pl-menu" id="menu">
        @foreach ($links as $name => $label)<li style="--i:{{ $loop->index }}"><a href="{{ route($name) }}" @if ($current === $name) aria-current="page" @endif>{{ $label }}</a></li>@endforeach
      </ul>
    </nav>
  </div>
</header>
