@props(['name', 'label', 'hint' => null])
<div class="mb-3">
    <label for="{{ $name }}" class="form-label">{{ $label }}</label>
    <select id="{{ $name }}" name="{{ $name }}" {{ $attributes->class(['form-select', 'is-invalid' => $errors->has($name)]) }}
        @error($name) aria-invalid="true" @enderror
        @if ($hint || $errors->has($name)) aria-describedby="{{ $name }}-help" @endif>
        {{ $slot }}
    </select>
    @error($name)
        <div class="invalid-feedback" id="{{ $name }}-help">{{ $message }}</div>
    @else
        @if ($hint) <div class="form-text" id="{{ $name }}-help">{{ $hint }}</div> @endif
    @enderror
</div>
