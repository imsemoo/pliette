{{--
  Our story: how a piece reaches the site. Every line here restates a rule the site already keeps
  (grades, sizes as labelled, styled images labelled, listed once, sold pieces stay marked). No dates,
  names or numbers until the owner gives them. Data: $grades (code => [name, note]).
--}}
@extends('layouts.site')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pages.css') }}">
@endpush

@section('body')
@include('home.top-bar', ['barDark' => false])
<main id="top" tabindex="-1" class="pg">
  <div class="pl-container">
    <x-pl.page-head :title="__('How we choose')">{{ __('We keep very few of the pieces we look at. This is what happens to the ones we keep.') }}</x-pl.page-head>

    <div class="pg-story">
      <p class="pg-story__lead">{{ __('Pliette began with a simple habit: looking carefully. We search for pieces from labels with a name for quality, turn each one inside out, and only list what we would be glad to receive ourselves.') }}</p>

      <section aria-labelledby="path-title">
        <h2 class="pg-help__title" id="path-title">{{ __('The path of a piece') }}</h2>
        <ol class="pg-steps">
          <li><span class="pg-steps__n" aria-hidden="true">01</span><div><h3>{{ __('Found') }}</h3><p>{{ __('Every piece is picked by a person, one at a time.') }}</p></div></li>
          <li><span class="pg-steps__n" aria-hidden="true">02</span><div><h3>{{ __('Checked seam by seam') }}</h3><p>{{ __('Fabric, stitching, elastic, fastenings and labels.') }}</p></div></li>
          <li><span class="pg-steps__n" aria-hidden="true">03</span><div><h3>{{ __('Graded') }}</h3><p>{{ __('Each piece gets one of four grades, from new with tags to pre-loved.') }} <a href="{{ route('help.condition') }}">{{ __('What each grade means') }}</a></p></div></li>
          <li><span class="pg-steps__n" aria-hidden="true">04</span><div><h3>{{ __('Sized as labelled') }}</h3><p>{{ __('The size on a piece is the size on its label, written the way the label gives it. Measurements appear only where they exist, with where they come from.') }}</p></div></li>
          <li><span class="pg-steps__n" aria-hidden="true">05</span><div><h3>{{ __('Photographed as it is') }}</h3><p>{{ __('A piece is shown on a dress form, never on a model. Styled images are labelled, the photos show the piece itself, and a flaw gets its own photograph.') }}</p></div></li>
          <li><span class="pg-steps__n" aria-hidden="true">06</span><div><h3>{{ __('Listed once') }}</h3><p>{{ __('Each piece is one of one. When it sells, it stays on the site, marked sold.') }}</p></div></li>
          <li><span class="pg-steps__n" aria-hidden="true">07</span><div><h3>{{ __('Folded and sealed') }}</h3><p>{{ __('Every order is folded in tissue and sealed.') }}</p></div></li>
        </ol>
      </section>

      <section aria-labelledby="never-title">
        <h2 class="pg-help__title" id="never-title">{{ __('What we never do') }}</h2>
        <ul class="pg-nevers">
          <li><b>{{ __('Invent urgency.') }}</b> {{ __('No countdowns and no “only a few left”. A piece is one of one, and that is all we say about it.') }}</li>
          <li><b>{{ __('Fill in a missing detail.') }}</b> {{ __('If a price, a grade or a measurement is not set, the page says so.') }}</li>
          <li><b>{{ __('Guess the fabric.') }}</b> {{ __('Composition is copied from the care label or the original listing, and the page says which.') }}</li>
        </ul>
      </section>

      <div class="pg-story__end">
        <a class="pl-btn" href="{{ route('shop') }}">{{ __('See every piece') }}</a>
        <a class="pl-btn pl-btn--secondary" href="{{ route('help.condition') }}">{{ __('How we describe a piece') }}</a>
      </div>
    </div>
  </div>
</main>
@include('home.footer')
@endsection

@push('scripts')
<script src="{{ asset('js/pliette.js') }}" defer></script>
@endpush
