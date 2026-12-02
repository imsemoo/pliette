{{--
  Help: condition grades, sizing and exchanges. Only what has been decided is stated here; shipping terms
  are not set yet, so they have no section. Data: $grades (code => [name, note]).
--}}
@extends('layouts.site')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pages.css') }}">
@endpush

@section('body')
@include('home.top-bar', ['barDark' => false])
<main id="top" tabindex="-1" class="pg">
  <div class="pl-container">
    <x-pl.page-head :title="__('How we describe a piece')">{{ __('Condition, size and exchanges, in the words we use on every piece.') }}</x-pl.page-head>

    <div class="pg-help">
      <nav class="pg-help__index" aria-label="{{ __('On this page') }}">
        <ol>
          <li><a href="#condition">{{ __('Condition') }}</a></li>
          <li><a href="#sizing">{{ __('Sizing') }}</a></li>
          <li><a href="#exchanges">{{ __('Exchanges') }}</a></li>
        </ol>
      </nav>

      <div class="pg-help__body">
        <section class="pg-help__sec" id="condition" aria-labelledby="condition-title">
          <h2 class="pg-help__title" id="condition-title">{{ __('Condition') }}</h2>
          <p class="pl-text">{{ __("Every piece is listed with one of four grades. The grade sits on the piece's image and is spelled out on its page.") }}</p>
          <dl class="pg-grades">
            @foreach ($grades as $code => $g)
            <div class="pg-grades__row"><dt><span class="pl-badge">{{ $code }}</span> {{ $g['name'] }}</dt><dd>{{ $g['note'] }}</dd></div>
            @endforeach
          </dl>
          <h3 class="pg-help__sub">{{ __('Styled images and photos') }}</h3>
          <p class="pl-text">{{ __("Some pieces are shown on a dress form in our room. Those images are styled, and each one is labelled “Styled image”. A piece's page also carries photos of the piece itself. Judge its condition from the photos.") }}</p>
        </section>

        <section class="pg-help__sec" id="sizing" aria-labelledby="sizing-title">
          <h2 class="pg-help__title" id="sizing-title">{{ __('Sizing') }}</h2>
          <p class="pl-text">{!! __('The size on a piece is the size on its label, written the way the label gives it, for example :example. Labels differ between brands and countries.', ['example' => '<span class="pg-mono" dir="ltr">4 (L / 40 / 12)</span>']) !!}</p>
          <p class="pl-text">{{ __('Where a piece has measurements, its page gives them in centimetres and says where they come from. Where it has none, its page says “Not measured yet”.') }}</p>
        </section>

        <section class="pg-help__sec" id="exchanges" aria-labelledby="exchanges-title">
          <h2 class="pg-help__title" id="exchanges-title">{{ __('Exchanges') }}</h2>
          <p class="pg-help__lead">{{ __('Exchange within 7 days of delivery.') }}</p>
        </section>
      </div>
    </div>
  </div>
</main>
@include('home.footer')
@endsection

@push('scripts')
<script src="{{ asset('js/pliette.js') }}" defer></script>
@endpush
