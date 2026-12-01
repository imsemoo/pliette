{{-- One question as a radio group: a fieldset of chip-style options. $options is value => label. --}}
@props(['name', 'legend', 'options', 'q' => null])
<fieldset {{ $attributes->class('hm-fs') }} @if ($q) data-q="{{ $q }}" @endif><legend>{{ $legend }}</legend><div class="hm-opts">@foreach ($options as $value => $label)<label class="hm-opt"><input type="radio" name="{{ $name }}" value="{{ $value }}">{{ $label }}</label>@endforeach</div>{{ $slot }}</fieldset>
