@props(['title', 'iconColor' => 'blue', 'icon'])

<div class="bg-gray-50 p-5 rounded-xl">
    <div class="flex items-center mb-3">
        <div class="p-1.5 bg-{{ $iconColor }}-100 rounded-lg mr-3">
            <svg class="w-6 h-6 text-{{ $iconColor }}-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                {!! $icon !!}
            </svg>
        </div>
        <h3 class="font-medium text-gray-500">{{ $title }}</h3>
    </div>
    {{ $slot }}
</div>
