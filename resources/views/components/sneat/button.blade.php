@props(['type' => 'primary', 'size' => '', 'disabled' => false, 'loading' => false])

@php
$classes = match($type) {
    'primary' => 'btn-primary',
    'secondary' => 'btn-secondary',
    'success' => 'btn-success',
    'danger' => 'btn-danger',
    'warning' => 'btn-warning',
    'info' => 'btn-info',
    'light' => 'btn-light',
    'dark' => 'btn-dark',
    'outline-primary' => 'btn-outline-primary',
    'outline-secondary' => 'btn-outline-secondary',
    default => 'btn-primary'
};

if ($size) {
    $classes .= ' btn-' . $size;
}

if ($loading) {
    $classes .= ' position-relative';
}
@endphp

<button {{ $disabled || $loading ? 'disabled' : '' }}
        {!! $attributes->merge(['type' => 'submit', 'class' => 'btn ' . $classes]) !!}>

    @if($loading)
        <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
    @endif

    {{ $slot }}
</button>
