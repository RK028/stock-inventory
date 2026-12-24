@php
    $statusClass = match ($status) {
        'pending' => 'text-bg-warning',
        'completed', 'confirmed' => 'text-bg-success',
        'cancelled' => 'text-bg-danger',
        default => 'text-bg-secondary',
    };
@endphp
<span class="badge {{ $statusClass }} text-capitalize">{{ $status }}</span>
