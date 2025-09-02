@props(['disabled' => false, 'label' => '', 'required' => false, 'id' => '', 'name' => '', 'type' => 'text', 'placeholder' => '', 'value' => '', 'class' => ''])

<div class="mb-3">
    @if($label)
        <label for="{{ $id ?: $name }}" class="form-label">
            {{ $label }}
            @if($required)
                <span class="text-danger">*</span>
            @endif
        </label>
    @endif

    <input {{ $disabled ? 'disabled' : '' }}
           id="{{ $id ?: $name }}"
           name="{{ $name }}"
           type="{{ $type }}"
           placeholder="{{ $placeholder }}"
           value="{{ old($name, $value) }}"
           {!! $attributes->merge(['class' => 'form-control ' . $class]) !!}
           @if($required) required @endif
           autocomplete="{{ $name }}" />

    @error($name)
        <div class="form-text text-danger">{{ $message }}</div>
    @enderror
</div>
