@props(['target', 'text', 'themeColor' => 'blue', 'icon'])

<a href="#{{ $target }}" class="group flex items-center px-3 py-2.5 sm:px-4 sm:py-3 text-gray-700 hover:bg-{{ $themeColor }}-50 rounded-xl hover:text-{{ $themeColor }}-600 transition-all duration-200 ease-in-out status-nav-item" data-target="{{ $target }}">
    <span class="flex items-center w-full">
        <span class="w-1.5 h-1.5 rounded-full bg-transparent group-hover:bg-{{ $themeColor }}-600 mr-3 transition-all duration-200 ease-in-out nav-indicator"></span>
        <svg class="w-5 h-5 mr-3 text-gray-400 group-hover:text-{{ $themeColor }}-500 transition-colors duration-200 ease-in-out flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            {!! $icon !!}
        </svg>
        <span class="font-medium truncate">{{ $text }}</span>
    </span>
</a>
