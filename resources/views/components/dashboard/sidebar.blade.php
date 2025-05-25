@props([
    'title',
    'subtitle',
    'themeColor' => 'blue'
])

<!-- Sidebar overlay - z-index below navbar but above content -->
<div id="sidebar-overlay" class="fixed inset-0 bg-gray-800 bg-opacity-50 z-30 lg:hidden hidden transition-opacity duration-300 ease-in-out"></div>

<!-- Sidebar - adjusted for mobile view -->
<aside id="sidebar" class="fixed lg:sticky top-0 left-0 w-4/5 sm:w-3/5 md:w-2/5 lg:w-72 bg-white shadow-lg h-screen z-40 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out overflow-y-auto pt-16 lg:pt-0" style="-webkit-overflow-scrolling: touch;">
    <div class="p-4 sm:p-6 text-sm sm:text-base h-full flex flex-col">
        <div class="flex-shrink-0">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="p-1.5 sm:p-2 bg-{{ $themeColor }}-100 rounded-lg">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-{{ $themeColor }}-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-lg sm:text-xl font-bold text-gray-800">{{ $title }}</h2>
                        <p class="text-xs sm:text-sm text-gray-500">{{ $subtitle }}</p>
                    </div>
                </div>
                <button id="close-sidebar" class="lg:hidden text-gray-500 hover:text-gray-700 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
        
        <nav class="mt-4 sm:mt-6 space-y-1 flex-1 overflow-y-auto">
            {{ $navItems }}
        </nav>
    </div>
</aside>
