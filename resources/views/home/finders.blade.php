{{--
  06 Discover your style and 07 Gift finder. Both are plain GET forms to the shop listing, so they work
  without JavaScript and the backend reads the answers as query parameters. With JavaScript (home.js)
  the quiz goes one question at a time and both show the matching pieces in place.
  Matching uses only what the catalogue records: kind and budget, plus size for gifts.
  Budget bands are upper limits in EGP, inclusive; matches.blade.php files each piece under one band.
--}}
@php
    $kinds = $categories->pluck('name', 'slug')->all();
    $bandLimits = ['low' => 5000, 'mid' => 15000];
    $bands = ['low' => 'Up to EGP 5,000', 'mid' => 'EGP 5,000 to 15,000', 'high' => 'Over EGP 15,000', 'any' => 'No limit'];
@endphp

<section class="hm-section" id="style" aria-labelledby="style-title">
  <div class="pl-container hm-quiz" data-hm-quiz>
    <div class="hm-quiz__intro"><div class="hm-rule"></div><h2 class="hm-head__title" id="style-title">Discover your style</h2><p class="hm-head__text">Four short questions. Skip any you like. We use your answers to narrow the pieces we show you.</p></div>
    <form class="hm-quiz__panel" method="get" action="{{ route('shop') }}">
      <div class="hm-quiz__bar" hidden data-hm-js><span class="pl-data" data-hm-count aria-live="polite">Question 1 of 4</span><span class="hm-quiz__dots" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i></span></div>
      <div>
        <x-pl.option-set data-step name="mood" q="Mood" legend="What are you drawn to?" :options="['soft' => 'Soft and delicate', 'minimal' => 'Clean and minimal', 'classic' => 'Rich and classic', 'playful' => 'Bright and playful']" />
        <x-pl.option-set data-step name="occasion" q="Occasion" legend="What is it for?" :options="['everyday' => 'Every day', 'sleep' => 'Sleep', 'home' => 'At home', 'holiday' => 'Holiday', 'special' => 'A special occasion']" />
        <x-pl.option-set data-step name="kind" q="Kind" legend="Which kind of piece?" :options="$kinds" />
        <x-pl.option-set data-step name="budget" q="Budget" legend="What would you like to spend?" :options="$bands" />
        <div class="hm-result" data-step hidden>
          <h3 class="pl-h2" tabindex="-1">Here is what you chose</h3>
          <dl data-hm-summary></dl>
          @include('home.matches', ['by' => 'kind budget'])
          <div><button class="pl-btn pl-btn--secondary" type="button" data-hm-restart>Start again</button></div>
        </div>
      </div>
      <div class="hm-quiz__nav" hidden data-hm-js><button class="pl-btn pl-btn--quiet" type="button" data-hm-back>Back</button><button class="pl-btn" type="button" data-hm-next>Next</button></div>
      <div class="hm-quiz__nav" data-hm-nojs><button class="pl-btn" type="submit">Show matching pieces</button></div>
    </form>
  </div>
</section>

<section class="hm-section hm-section--tight" id="gift" aria-labelledby="gift-title">
  <div class="pl-container">
    <div class="hm-gift">
      <div class="hm-gift__intro"><p class="pl-data">Gift finder</p><h2 class="hm-head__title" id="gift-title">Choosing for her?</h2><p class="hm-head__text">Answer what you know and leave the rest. We will point you to pieces that are hard to get wrong.</p>
        <div class="hm-note"><b>Not sure of her size?</b><span>Robes and accessories are the safest choices. They fit across several sizes.</span></div></div>
      <form class="hm-gift__form" method="get" action="{{ route('shop') }}" data-hm-gift>
        <x-pl.option-set name="occasion" q="Occasion" legend="What is the occasion?" :options="['birthday' => 'Birthday', 'anniversary' => 'Anniversary', 'wedding' => 'Wedding or engagement', 'none' => 'No occasion']" />
        <x-pl.option-set name="kind" q="Gift" legend="What kind of gift?" :options="['robes' => 'A robe', 'lingerie' => 'Lingerie', 'sleepwear' => 'Sleepwear', 'homewear' => 'Homewear', 'accessories' => 'Accessories', 'any' => 'Help me choose']" />
        <x-pl.option-set name="size" q="Her size" legend="Do you know her size?" :options="['xs' => 'XS', 's' => 'S', 'm' => 'M', 'l' => 'L', 'xl' => 'XL', 'any' => 'I do not know']" />
        <x-pl.option-set name="taste" q="Her taste" legend="What does she usually wear?" :options="['soft' => 'Soft colours', 'dark' => 'Dark colours', 'prints' => 'Prints', 'any' => 'I am not sure']" />
        <x-pl.option-set name="budget" q="Budget" legend="What would you like to spend?" :options="$bands" />
        <div class="hm-gift__foot"><button class="pl-btn" type="submit">Find a gift</button><span class="pl-small">Every order is folded in tissue and sealed.</span></div>
        <div class="hm-result hm-note" data-hm-gift-result hidden><b>Your answers</b><dl></dl>@include('home.matches', ['by' => 'kind size budget'])</div>
      </form>
    </div>
  </div>
</section>
