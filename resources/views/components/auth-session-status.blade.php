@props(['status'])

@if ($status)
    <div class="alert-success mb-4">
        {{ $status }}
    </div>
@endif
