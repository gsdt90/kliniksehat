@props(['active' => false])

<li class="nav-item">
    <a class="{{ $active ? 'active' : '' }} nav-link d-flex align-items-center gap-2"
        {{ $attributes }}>{{ $slot }}</a>
</li>
