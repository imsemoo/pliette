{{--
  The Discovery Room hero, server side. This markup is the page's static fallback (no script, reduced
  motion, slow network) and React hydrates it in place (public/js/hero.js).
  Hydration needs this to match React's own render node for node, so:
   - the tree inside #hero-root has no whitespace between tags: each line ends in a Blade comment;
   - change this file and public/js/hero.js together, then run build/test-hero-parity.js.
  $hero is the same array that is passed to React as its props.
--}}
@props(['hero'])
@php($r = $hero['room'])
@php($p = $hero['piece'])
@php($c = $hero['copy'])
<div id="hero-root" class="dr-root"><section class="dr" aria-labelledby="dr-title">{{--
--}}<div class="dr__scene">{{--
  --}}<div class="dr__room dr__room--plate" data-depth="0.3"><img class="dr__plate" src="{{ $r['src'] }}" srcset="{{ $r['srcSet'] }}" sizes="{{ $r['sizes'] }}" width="{{ $r['width'] }}" height="{{ $r['height'] }}" alt="" decoding="async"></div>{{--
  --}}<div class="dr__case-wrap">{{--
    --}}<div class="dr__light" aria-hidden="true"></div><div class="dr__pool" aria-hidden="true"></div>{{--
    --}}<div class="dr__glass{{ isset($p['back']) ? ' can-turn' : '' }}"><div class="dr__stage">{{--
      --}}<img class="dr__piece dr__piece--front" src="{{ $p['image'] }}" srcset="{{ $p['srcSet'] }}" sizes="{{ $p['sizes'] }}" alt="{{ $p['alt'] }}" width="{{ $p['width'] }}" height="{{ $p['height'] }}" decoding="async" draggable="false">{{--
      --}}@isset($p['back'])<img class="dr__piece dr__piece--back" src="{{ $p['back']['image'] }}" srcset="{{ $p['back']['srcSet'] }}" sizes="{{ $p['sizes'] }}" alt="{{ $p['back']['alt'] }}" aria-hidden="true" width="{{ $p['width'] }}" height="{{ $p['height'] }}" decoding="async" draggable="false"><i class="dr__sweep" aria-hidden="true"></i>@endisset{{--
    --}}</div></div>{{--
    --}}<div class="dr__plinth" aria-hidden="true"><div class="dr__refl"><img src="{{ $p['reflection'] ?? $p['image'] }}" alt=""></div></div>{{--
    --}}@isset($p['back'])<button class="dr__flip" type="button"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12a8 8 0 0 1 14-5.3M20 12a8 8 0 0 1-14 5.3M18 3v4h-4M6 21v-4h4"></path></svg>{{ __('See the back') }}</button>@endisset{{--
    --}}<button class="dr__hot" type="button" aria-expanded="false" aria-controls="dr-card" aria-label="{{ __('Show piece details') }}"></button>{{--
    --}}<div class="dr__card" id="dr-card" hidden=""><dl>{{--
      --}}<dt>{{ __('Brand') }}</dt><dd>{{ $p['brand'] }}</dd><dt>{{ __('Piece') }}</dt><dd>{{ $p['name'] }}</dd>{{--
      --}}@if (!empty($p['fabric']))<dt>{{ __('Fabric') }}</dt><dd>{{ $p['fabric'] }}</dd>@endif{{--
      --}}<dt>{{ __('Size') }}</dt><dd>{{ $p['size'] }}</dd><dt>{{ __('Cond.') }}</dt><dd>{{ $p['condition'] }}</dd>{{--
      --}}<dt>{{ __('Qty') }}</dt><dd>{{ $p['stock'] }} <span class="pl-seal"></span></dd>{{--
    --}}</dl><a href="{{ $p['href'] }}" tabindex="-1">{{ __('View this piece') }}</a></div>{{--
  --}}</div>{{--
  --}}<div class="dr__drape dr__drape--l" data-depth="1.3"><div class="dr__curtain"><i></i></div></div>{{--
  --}}<div class="dr__drape dr__drape--r" data-depth="1.3"><div class="dr__curtain"><i></i></div></div>{{--
--}}</div>{{--
--}}<canvas class="dr__ribbon" aria-hidden="true"></canvas>{{--
--}}<div class="dr__mark" aria-hidden="true"><x-pl.logo file="pliette-wordmark-reversed" suffix="mark" /></div>{{--
--}}<div class="pl-container dr__in"><div class="dr__copy">{{--
  --}}<p class="dr__eyebrow">{{ $c['eyebrow'] }}</p>{{--
  --}}<h1 class="dr__title" id="dr-title">@foreach ($c['lines'] as $line)<span class="dr__line"><span>@if ($loop->last)<i>{{ $line }}</i>@else{{ $line }} @endif</span></span>@endforeach</h1>{{--
  --}}<p class="dr__sub">{{ $c['sub'] }}</p>{{--
  --}}<div class="dr__cta"><a class="pl-btn pl-btn--on-brand" href="{{ $c['cta']['href'] }}">{{ $c['cta']['label'] }}</a></div>{{--
--}}</div></div>{{--
--}}</section></div>
<script type="application/json" id="hero-props">@json($hero)</script>
