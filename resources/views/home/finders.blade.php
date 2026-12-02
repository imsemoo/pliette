{{--
  06 Discover your style and 07 Gift finder. Both are plain GET forms to the shop listing, so they work
  without JavaScript and the backend reads the answers as query parameters. With JavaScript (home.js)
  the quiz goes one question at a time and both show the matching pieces in place.
  Matching uses only what the catalogue records: kind and budget, plus size for gifts.
  Budget bands are upper limits in EGP, inclusive; the controller files each piece under one ($product->band).
--}}
@php
    $kinds = $categories->pluck('name', 'slug')->all();
    $bands = $bands + ['any' => __('No limit')];   // bands come from the controller, shared with the shop filter
@endphp

<section class="hm-section" id="style" aria-labelledby="style-title">
  <div class="pl-container hm-quiz" data-hm-quiz>
    <div class="hm-quiz__intro"><div class="hm-rule"></div><h2 class="hm-head__title" id="style-title">{{ __('Discover your style') }}</h2><p class="hm-head__text">{{ __('Four short questions. Skip any you like. We use your answers to narrow the pieces we show you.') }}</p></div>
    <form class="hm-quiz__panel" method="get" action="{{ route('shop') }}">
      <div class="hm-quiz__bar" hidden data-hm-js><span class="pl-data" data-hm-count aria-live="polite">{{ __('Question :n of :total', ['n' => 1, 'total' => 4]) }}</span><span class="hm-quiz__dots" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i></span></div>
      <div>
        <x-pl.option-set data-step name="mood" :q="__('Mood')" :legend="__('What are you drawn to?')" :options="['soft' => __('Soft and delicate'), 'minimal' => __('Clean and minimal'), 'classic' => __('Rich and classic'), 'playful' => __('Bright and playful')]" />
        <x-pl.option-set data-step name="occasion" :q="__('Occasion')" :legend="__('What is it for?')" :options="['everyday' => __('Every day'), 'sleep' => __('Sleep'), 'home' => __('At home'), 'holiday' => __('Holiday'), 'special' => __('A special occasion')]" />
        <x-pl.option-set data-step name="kind" :q="__('Kind')" :legend="__('Which kind of piece?')" :options="$kinds" />
        <x-pl.option-set data-step name="budget" :q="__('Budget')" :legend="__('What would you like to spend?')" :options="$bands" />
        <div class="hm-result" data-step hidden>
          <h3 class="pl-h2" tabindex="-1">{{ __('Here is what you chose') }}</h3>
          <dl data-hm-summary></dl>
          @include('home.matches', ['by' => 'kind budget'])
          <div><button class="pl-btn pl-btn--secondary" type="button" data-hm-restart>{{ __('Start again') }}</button></div>
        </div>
      </div>
      <div class="hm-quiz__nav" hidden data-hm-js><button class="pl-btn pl-btn--quiet" type="button" data-hm-back>{{ __('Previous') }}</button><button class="pl-btn" type="button" data-hm-next>{{ __('Next') }}</button></div>
      <div class="hm-quiz__nav" data-hm-nojs><button class="pl-btn" type="submit">{{ __('Show matching pieces') }}</button></div>
    </form>
  </div>
</section>

<section class="hm-section hm-section--tight" id="gift" aria-labelledby="gift-title">
  <div class="pl-container">
    <div class="hm-gift">
      <div class="hm-gift__intro"><p class="pl-data">{{ __('Gift finder') }}</p><h2 class="hm-head__title" id="gift-title">{{ __('Choosing for her?') }}</h2><p class="hm-head__text">{{ __('Answer what you know and leave the rest. We will point you to pieces that are hard to get wrong.') }}</p>
        <div class="hm-note"><b>{{ __('Not sure of her size?') }}</b><span>{{ __('Robes and accessories are the safest choices. They fit across several sizes.') }}</span></div></div>
      <form class="hm-gift__form" method="get" action="{{ route('shop') }}" data-hm-gift>
        <x-pl.option-set name="occasion" :q="__('Occasion')" :legend="__('What is the occasion?')" :options="['birthday' => __('Birthday'), 'anniversary' => __('Anniversary'), 'wedding' => __('Wedding or engagement'), 'none' => __('No occasion')]" />
        <x-pl.option-set name="kind" :q="__('Gift')" :legend="__('What kind of gift?')" :options="['robes' => __('A robe'), 'lingerie' => __('Lingerie'), 'sleepwear' => __('Sleepwear'), 'homewear' => __('Homewear'), 'accessories' => __('Accessories'), 'any' => __('Help me choose')]" />
        <x-pl.option-set name="size" :q="__('Her size')" :legend="__('Do you know her size?')" :options="['xs' => 'XS', 's' => 'S', 'm' => 'M', 'l' => 'L', 'xl' => 'XL', 'any' => __('I do not know')]" />
        <x-pl.option-set name="taste" :q="__('Her taste')" :legend="__('What does she usually wear?')" :options="['soft' => __('Soft colours'), 'dark' => __('Dark colours'), 'prints' => __('Prints'), 'any' => __('I am not sure')]" />
        <x-pl.option-set name="budget" :q="__('Budget')" :legend="__('What is your budget?')" :options="$bands" />
        <div class="hm-gift__foot"><button class="pl-btn" type="submit">{{ __('Find a gift') }}</button><span class="pl-small">{{ __('Every order is folded in tissue and sealed.') }}</span></div>
        <div class="hm-result hm-note" data-hm-gift-result hidden><b>{{ __('Your answers') }}</b><dl></dl>@include('home.matches', ['by' => 'kind size budget'])</div>
      </form>
    </div>
  </div>
</section>
