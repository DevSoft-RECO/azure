@props([
    'type' => 'success', // success, error, info
    'title' => '',
    'message' => '',
    'duration' => 4000, // duración en msd
])

@php
    $colors = [
        'success' => ['bg' => 'bg-teal-100', 'border' => 'border-teal-500', 'text' => 'text-teal-900', 'icon' => 'text-teal-500'],
        'error' => ['bg' => 'bg-red-100', 'border' => 'border-red-500', 'text' => 'text-red-900', 'icon' => 'text-red-500'],
        'info' => ['bg' => 'bg-blue-100', 'border' => 'border-blue-500', 'text' => 'text-blue-900', 'icon' => 'text-blue-500'],
    ];

    $c = $colors[$type] ?? $colors['info'];
@endphp

<div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, {{ $duration }})"
     class="{{ $c['bg'] }} border-t-4 {{ $c['border'] }} rounded-b {{ $c['text'] }} px-4 py-3 shadow-md mb-4" role="alert">
    <div class="flex">
        <div class="py-1">
            <svg class="fill-current h-6 w-6 {{ $c['icon'] }} mr-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                @if($type === 'success')
                    <path d="M2.93 17.07A10 10 0 1 1 17.07 2.93 10 10 0 0 1 2.93 17.07zm12.73-1.41A8 8 0 1 0 4.34 4.34a8 8 0 0 0 11.32 11.32zM9 11V9h2v6H9v-4zm0-6h2v2H9V5z"/>
                @elseif($type === 'error')
                    <path d="M10 0C4.486 0 0 4.486 0 10s4.486 10 10 10 10-4.486 10-10S15.514 0 10 0zm1 15H9v-2h2v2zm0-4H9V5h2v6z"/>
                @else
                    <path d="M10 0C4.486 0 0 4.486 0 10s4.486 10 10 10 10-4.486 10-10S15.514 0 10 0zm1 15H9v-2h2v2zm0-4H9V5h2v6z"/>
                @endif
            </svg>
        </div>
        <div>
            <p class="font-bold">{{ $title }}</p>
            <p class="text-sm">{{ $message }}</p>
        </div>
    </div>
</div>
