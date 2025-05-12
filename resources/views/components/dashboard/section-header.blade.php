@props(['title', 'accentColor' => 'blue', 'statusText' => null, 'statusColor' => 'blue'])

<div class="flex justify-between items-center mb-6">
    <h2 class="text-xl font-bold text-gray-800 flex items-center">
        <span class="w-2 h-6 bg-{{ $accentColor }}-600 rounded-full mr-3"></span>
        {{ $title }}
    </h2>
    
    @if($statusText)
        <span class="px-3 py-1 text-sm bg-{{ $statusColor }}-50 text-{{ $statusColor }}-600 rounded-full font-medium">{{ $statusText }}</span>
    @endif
    
    @if(isset($slot) && !empty(trim($slot)))
        {{ $slot }}
    @endif
</div>
