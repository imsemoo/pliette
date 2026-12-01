{{--
  Homepage. Data: $products, $categories, $edits (collections) and $hero (the React hero's props),
  all prepared by the controller (build/render.php until the Laravel backend exists).
--}}
@extends('layouts.site')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/home.css') }}">
<link rel="stylesheet" href="{{ asset('css/hero.css') }}">
@endpush

@push('head')
{{-- the room photograph is the largest thing on first paint: fetch it before the CSS asks for it --}}
<link rel="preload" as="image" imagesrcset="{{ $hero['room']['srcSet'] }}" imagesizes="{{ $hero['room']['sizes'] }}" fetchpriority="high">
{{-- first visit with motion allowed: keep the room dark until the hero script takes over (2 s at most, so the first paint is never held for long) --}}
<script>(function(){var d=document.documentElement,s=false;try{s=sessionStorage.getItem('pl-room')==='1'}catch(e){}if(!s&&!matchMedia('(prefers-reduced-motion: reduce)').matches){d.classList.add('dr-pending');setTimeout(function(){d.classList.remove('dr-pending')},2000)}})();</script>
@endpush

@section('body')
@include('home.top-bar')
<main id="top" tabindex="-1">
  <x-pl.discovery-room :hero="$hero" />
  <div class="dr-after" data-room-after>
    <div class="pl-container">
      <ul class="hm-facts">
        <li><b>Hand-picked</b><span>From labels you already know</span></li>
        <li><b>Four grades</b><span>Condition stated on every piece</span></li>
        <li><b>One of one</b><span>No restocks, no repeats</span></li>
        <li><b>Measured flat</b><span>Sizes given in centimetres</span></li>
      </ul>
    </div>
    @include('home.catalogue')
    @include('home.finders')
    @include('home.story')
  </div>
</main>
<div class="dr-after dr-after--flat">
  @include('home.footer')
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/react/18.3.1/umd/react.production.min.js" defer></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/react-dom/18.3.1/umd/react-dom.production.min.js" defer></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js" defer></script>
<script src="{{ asset('js/pliette.js') }}" defer></script>
<script src="{{ asset('js/home.js') }}" defer></script>
<script src="{{ asset('js/hero.js') }}" defer></script>
<script src="{{ asset('js/discovery.js') }}" defer></script>
@if ($artifact ?? false)
{{-- preview only: no mailing service is connected, so say so instead of posting --}}
<script>document.addEventListener('pl:subscribe',function(e){e.preventDefault();e.detail.help.textContent='Preview only. No address was stored.';});</script>
@endif
@endpush
