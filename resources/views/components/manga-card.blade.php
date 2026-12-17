@props(['manga'])

<div class="group relative overflow-hidden bg-ba-white rounded-[2rem] shadow-[0_4px_20px_-4px_rgba(0,174,239,0.1)] border border-gray-50 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-[0_12px_30px_-4px_rgba(0,174,239,0.2)] flex flex-col h-full">
    
    <!-- Bagian Cover -->
    <a href="{{ route('manga.show', $manga->slug) }}" wire:navigate class="block aspect-[3/4] overflow-hidden relative">
        <img src="{{ $manga->jetpack_cover }}" alt="{{ $manga->title }}" loading="lazy" 
             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
        
        <!-- Gradién hideung sakedik di handap améh bersih -->
        <div class="absolute inset-0 bg-linear-to-t from-black/60 via-transparent to-transparent opacity-80"></div>
        
        <!-- Badge Status (Upami aya) -->
        @if($manga->status)
            <span class="absolute top-3 right-3 bg-ba-cyan/90 text-white text-xs font-bold px-3 py-1 rounded-full backdrop-blur-md shadow-sm">
                {{ ucfirst($manga->status) }}
            </span>
        @endif
    </a>
    
    <!-- Bagian Téks & Info -->
    <div class="p-5 flex-1 flex flex-col justify-between">
        <a href="{{ route('manga.show', $manga->slug) }}" wire:navigate>
            <!-- Judul nganggo Font Borex -->
            <h3 class="font-secondary font-semibold text-xl text-ba-text line-clamp-2 leading-tight group-hover:text-ba-cyan transition-colors">
                {{ $manga->title }}
            </h3>
        </a>
        <div class="mt-3 flex items-center justify-between text-sm text-ba-muted font-secondary">
            <span class="truncate pr-2">{{ $manga->author ?? 'Unknown Author' }}</span>
        </div>
    </div>
</div>