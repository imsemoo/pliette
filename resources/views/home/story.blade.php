{{-- 08 Brand story, 09 Trust and transparency, 10 Newsletter: editorial content, no catalogue data. --}}
<section class="hm-section hm-section--tight" id="story" aria-labelledby="story-title">
  <div class="pl-container">
    {{-- Text only until the approved still life (a piece folded into tissue under the seal) exists;
         then restore the media column and drop --solo. --}}
    <div class="pl-editorial pl-editorial--solo">
      <div class="pl-editorial__body"><div class="hm-rule hm-rule--full"></div><p class="pl-data">Our story</p><h2 class="hm-head__title" id="story-title">We keep <i>very few</i> of the pieces we look at.</h2>
        <p class="pl-text">Pliette began with a simple habit: looking carefully. We search for pieces from labels with a name for quality, turn each one inside out, and only list what we would be glad to receive ourselves.</p>
        <ul class="hm-story__list">
          <li><x-pl.icon name="search" /><div><b>Chosen by hand</b><span>Every piece is picked by a person, one at a time.</span></div></li>
          <li><x-pl.icon name="fabric" /><div><b>Checked seam by seam</b><span>Fabric, stitching, elastic, fastenings and labels.</span></div></li>
          <li><x-pl.icon name="tag" /><div><b>Described as it is</b><span>Condition, measurements and any flaw, in plain words.</span></div></li>
        </ul>
        <a class="hm-link" href="{{ route('story') }}">Read how we choose <x-pl.icon name="arrow" /></a></div>
    </div>
  </div>
</section>

<section class="hm-section hm-section--tight" id="trust" aria-labelledby="trust-title">
  <div class="pl-container">
    <x-pl.section-head id="trust-title" title="Nothing left unsaid">Before you buy, you know the condition, the measurements, the fabric and the terms.</x-pl.section-head>
    <div class="hm-trust">
      <ul class="hm-grades" aria-label="Condition grades">
        <li><span class="pl-badge">NWT</span><div><b>New with tags</b><span>Never worn. The original tags are still attached.</span></div></li>
        <li><span class="pl-badge">NWOT</span><div><b>New, no tags</b><span>Never worn. Tags removed or missing.</span></div></li>
        <li><span class="pl-badge">LN</span><div><b>Like new</b><span>Gently worn. No visible signs of wear.</span></div></li>
        <li><span class="pl-badge">PL</span><div><b>Pre-loved</b><span>Worn. Any sign of wear is photographed and described.</span></div></li>
      </ul>
      <ul class="hm-proofs">
        <li><x-pl.icon name="size" /><b>Measured flat</b><span>Each piece is measured in centimetres, next to the size on its label.</span></li>
        <li><x-pl.icon name="fabric" /><b>Fabric as labelled</b><span>Composition is copied from the care label, never guessed.</span></li>
        <li><x-pl.icon name="search" /><b>Flaws shown</b><span>A flaw gets its own photograph and a line in the description.</span></li>
        <li><x-pl.icon name="exchange" /><b>Exchanges</b><span>Exchange within 7 days of delivery. The terms are shown on every product page before you pay.</span></li>
        <li><x-pl.icon name="check" /><b>Underwear and swimwear</b><span class="hm-tbc">&lt;rule to be decided, for example: sold only when new&gt;</span></li>
      </ul>
    </div>
  </div>
</section>

<section id="newsletter" aria-labelledby="nl-title">
  <div class="pl-container hm-nl">
    <div class="pl-newsletter">
      <div class="pl-stack"><p class="pl-data">First look</p><h2 class="pl-h1" id="nl-title">New finds, <i>before they are gone.</i></h2><p class="pl-text">One email when new pieces arrive. Each piece is listed once, so early matters.</p></div>
      <form class="pl-newsletter__form" method="post" action="{{ route('newsletter.store') }}" data-pl-newsletter data-msg-invalid="Enter an email address like name@example.com." novalidate>
        {!! csrf_field() !!}
        <label class="pl-label" for="nl">Email address</label>
        <input class="pl-input" id="nl" name="email" type="email" autocomplete="email" placeholder="name@example.com" aria-describedby="nl-help" required>
        <button class="pl-btn pl-btn--on-brand" type="submit">Subscribe</button>
        <p class="pl-help" id="nl-help" aria-live="polite"></p>
      </form>
    </div>
  </div>
</section>
