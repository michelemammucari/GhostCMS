@props(['name', 'label', 'type' => 'text', 'value' => null, 'hint' => null])
<div class="mb-3">
    <label for="{{ $name }}" class="form-label">{{ $label }}</label>
    <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}"
        @unless (in_array($type, ['password', 'file'])) value="{{ old($name, $value) }}" @endunless
        {{ $attributes->class(['form-control', 'is-invalid' => $errors->has($name)]) }}
        @error($name) aria-invalid="true" @enderror
        @if ($hint || $errors->has($name)) aria-describedby="{{ $name }}-help" @endif>
    @error($name)
        <div class="invalid-feedback" id="{{ $name }}-help">{{ $message }}</div>
    @else
        @if ($hint) <div class="form-text" id="{{ $name }}-help">{{ $hint }}</div> @endif
    @enderror
</div>
