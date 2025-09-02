@props(['disabled' => false, 'label' => '', 'required' => false, 'id' => '', 'name' => '', 'placeholder' => '', 'value' => '', 'class' => ''])

<div class="mb-3 form-password-toggle">
    @if($label)
        <label for="{{ $id ?: $name }}" class="form-label">
            {{ $label }}
            @if($required)
                <span class="text-danger">*</span>
            @endif
        </label>
    @endif

    <div class="input-group input-group-merge">
        <input {{ $disabled ? 'disabled' : '' }}
               id="{{ $id ?: $name }}"
               name="{{ $name }}"
               type="password"
               placeholder="{{ $placeholder }}"
               value="{{ old($name, $value) }}"
               {!! $attributes->merge(['class' => 'form-control ' . $class]) !!}
               @if($required) required @endif
               autocomplete="{{ $name }}" />
        <span class="input-group-text cursor-pointer">
            <i class="bx bx-hide"></i>
        </span>
    </div>

    @error($name)
        <div class="form-text text-danger">{{ $message }}</div>
    @enderror
</div>
