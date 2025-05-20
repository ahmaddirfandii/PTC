@php
    $imagePath = $getState();
    
    // Log untuk debugging
    \Illuminate\Support\Facades\Log::info('Rendering image with path: ' . $imagePath);
    
    // Default image path
    $defaultImage = asset('images/default-news.jpg');
    
    if (!$imagePath) {
        $imageUrl = $defaultImage;
    } elseif (str_starts_with($imagePath, 'http')) {
        $imageUrl = $imagePath;
    } else {
        // Hapus 'storage/' dari awal path jika ada
        $relativePath = str_replace('storage/', '', $imagePath);
        $publicPath = 'storage/berita/' . basename($relativePath);
        
        if (file_exists(public_path($publicPath))) {
            $imageUrl = asset($publicPath);
        } elseif (file_exists(public_path('storage/' . $relativePath))) {
            $imageUrl = asset('storage/' . $relativePath);
        } else {
            $imageUrl = $defaultImage;
            \Illuminate\Support\Facades\Log::warning('Gambar tidak ditemukan: ' . $imagePath);
        }
    }
@endphp

<div class="flex items-center">
    <a href="{{ $imageUrl }}" target="_blank" class="block w-20 h-16 overflow-hidden rounded">
        <img 
            src="{{ $imageUrl }}" 
            alt="Gambar Berita"
            class="w-full h-full object-cover"
            onerror="this.onerror=null; this.src='{{ $defaultImage }}'"
        >
    </a>
</div>
