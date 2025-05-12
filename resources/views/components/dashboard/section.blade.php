@props(['id'])

<section id="{{ $id }}" class="mb-8">
    <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
        {{ $slot }}
    </div>
</section>
