@props(['themeColor' => 'blue'])

<div class="lg:hidden fixed top-16 left-4 z-40">
    <button id="mobile-menu-button" class="p-2 rounded-md bg-white shadow-md text-gray-600 hover:bg-{{ $themeColor }}-50 hover:text-{{ $themeColor }}-600 focus:outline-none focus:ring-2 focus:ring-{{ $themeColor }}-500 transition-colors duration-200" aria-label="Toggle menu">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
    </button>
</div>
