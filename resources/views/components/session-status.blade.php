@if ($status)
    <div {{ $attributes->merge(['class' => 'alert alert-success']) }} role="alert">
        <i class="bx bx-check-circle me-2"></i>
        {{ $status }}
    </div>
@endif
