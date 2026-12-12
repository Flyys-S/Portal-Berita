@props(['status'])

@php
    $badge = \App\Support\PortalHelper::statusBadge($status);
@endphp

<span {{ $attributes->merge(['class' => 'px-2.5 py-0.5 rounded-full text-xs font-medium '.$badge['class']]) }}>
    {{ $badge['label'] }}
</span>
