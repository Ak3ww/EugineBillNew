@props(['uid'])

<div {{ $attributes->merge(['class' => 'inline-flex items-center space-x-1.5 px-2.5 py-1 bg-eugine-navy/5 border border-eugine-navy/10 rounded-lg text-xs font-semibold text-eugine-navy tracking-wide shadow-sm']) }}>
    <i class="fas fa-fingerprint opacity-70"></i>
    <span>{{ $uid ?? 'UID-000000' }}</span>
</div>
