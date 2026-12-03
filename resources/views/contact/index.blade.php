{{--
  Contact. The channel (WhatsApp, Instagram or email) is not decided yet, so its place shows a visible
  placeholder rather than an invented address. There is no form: nothing here sends a message.
--}}
@extends('layouts.site')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pages.css') }}">
@endpush

@section('body')
@include('home.top-bar', ['barDark' => false])
<main id="top" tabindex="-1" class="pg">
  <div class="pl-container">
    <x-pl.page-head :title="__('Contact')">{{ __('Ask about a piece, a size or an order.') }}</x-pl.page-head>

    <div class="pg-contact">
      <section class="pg-contact__way" aria-labelledby="way-title">
        <h2 class="pg-help__title" id="way-title">{{ __('Write to us') }}</h2>
        <p class="pg-tbc">{{ __('<contact channel to be decided: WhatsApp, Instagram or email>') }}</p>
        <p class="pl-text">{{ __('Writing about a piece? Send its link, so we know exactly which one you mean.') }}</p>
      </section>

      <section class="pg-contact__first" aria-labelledby="first-title">
        <h2 class="pg-help__sub" id="first-title">{{ __('It may already be answered') }}</h2>
        <ul class="pg-links">
          <li><a href="{{ route('help.condition') }}">{{ __('What the condition grades mean') }}</a></li>
          <li><a href="{{ route('help.size') }}">{{ __('How sizes are given') }}</a></li>
          <li><a href="{{ route('help.exchanges') }}">{{ __('Exchanges') }}</a></li>
          <li><a href="{{ route('story') }}">{{ __('How we choose') }}</a></li>
        </ul>
      </section>
    </div>
  </div>
</main>
@include('home.footer')
@endsection

@push('scripts')
<script src="{{ asset('js/pliette.js') }}" defer></script>
@endpush
