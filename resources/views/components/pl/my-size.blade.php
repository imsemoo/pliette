{{--
  "My size": a small dialog where a visitor sets her usual letter size and, if she likes, her waist in centimetres.
  Saved in this browser only (fit.js, localStorage key pl-size). Pages use it to mark pieces as her size and to
  check a piece's measured range. It compares labels and measurements; it does not promise a fit.
  Open it with any button carrying data-fit-open.
--}}
@props(['sizes' => ['xs' => 'XS', 's' => 'S', 'm' => 'M', 'l' => 'L', 'xl' => 'XL']])
<dialog class="pl-size" id="my-size" aria-labelledby="my-size-title" data-fit-dialog>
  <form class="pl-size__form" method="dialog" novalidate data-fit-form>
    <div class="pl-size__head">
      <h2 class="pl-size__title" id="my-size-title">{{ __('My size') }}</h2>
      <button class="pl-icon-btn" type="button" value="cancel" aria-label="{{ __('Close') }}" data-fit-close><x-pl.icon name="close" /></button>
    </div>
    <p class="pl-small pl-size__lede">{{ __('Set it once and every piece shows how its label compares with your size. Saved in this browser only.') }}</p>
    <fieldset class="pl-size__set">
      <legend class="pl-size__legend">{{ __('Your usual size') }}</legend>
      <div class="pl-size__opts">
        @foreach ($sizes as $value => $label)
        <label class="pl-size__opt"><input class="pl-sr" type="radio" name="letter" value="{{ $value }}"><span>{{ $label }}</span></label>
        @endforeach
      </div>
    </fieldset>
    <div class="pl-field pl-size__waist">
      <label class="pl-size__legend" for="my-waist">{{ __('Your waist, in cm') }} <span class="pl-size__optional">{{ __('optional') }}</span></label>
      <input class="pl-input" id="my-waist" name="waist" type="number" inputmode="numeric" min="40" max="160" step="1" placeholder="{{ __('e.g. 72') }}" aria-describedby="my-waist-help my-size-error">
      <p class="pl-help" id="my-waist-help">{{ __('Around your natural waist, the narrowest part. Used only where a piece has a measured waist.') }}</p>
    </div>
    <p class="pl-help pl-help--error" id="my-size-error" data-fit-error role="alert"></p>
    <div class="pl-size__actions">
      <button class="pl-btn" type="submit" value="save" data-fit-save>{{ __('Save my size') }}</button>
      <button class="pl-btn pl-btn--quiet" type="button" data-fit-clear>{{ __('Clear') }}</button>
    </div>
  </form>
</dialog>
