@props(['registration'])

<span
    {{ $attributes->class(['badge', $registration->status_color, 'rounded-pill fw-normal']) }}>{{ str($registration->status)->replace('_', ' ')->ucfirst() }}
</span>
