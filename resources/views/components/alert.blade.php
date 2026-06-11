@props(['type' => 'success', 'timeout' => 4000])

@php
    $seconds = $timeout / 1000;
    $colors =
        [
            'success' => 'bg-emerald-50 border-emerald-500 text-emerald-700',
            'error' => 'bg-red-50 border-red-500 text-red-700',
        ][$type] ?? $colors['success'];
@endphp
<style>
    @keyframes fadeOut {
        0% {
            opacity: 1;
            max-height: 200px;
            margin-bottom: 1.5rem;
        }

        100% {
            opacity: 0;
            max-height: 0;
            margin-bottom: 0;
            padding: 0;
            border: none;
            visibility: hidden;
        }
    }

    .animate-alert-hide {
        animation: fadeOut 0.5s forwards;
    }
</style>

<div {{ $attributes->merge([
    'class' => "$colors border-r-4 px-6 py-4 rounded-xl mb-6 flex justify-between items-center animate-alert-hide",
]) }}
    style="animation-delay: {{ $seconds }}s;">
    {{ $slot }}
</div>
