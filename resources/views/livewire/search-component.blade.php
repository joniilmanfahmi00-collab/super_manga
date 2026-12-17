<div class="relative w-full max-w-sm" x-data="{ open: false }" @click.outside="open = false">
    <!-- Kotak Input -->
    <div class="relative">
        <input 
            type="text" 
            wire:model.live.debounce.300ms="search"
            @focus="open = true"
            placeholder="Search manga..."
            class="w-full bg-ba-cream border-2 border-transparent text-ba-text text-sm rounded-full focus:ring-0 focus:border-ba-cyan focus:bg-white block pl-11 pr-4 py-2.5 transition-all duration-300 font-secondary outline-none placeholder-ba-muted shadow-sm"
        >
        <!-- Ikon Kaca Pembesar -->
        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-ba-muted">
            <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
            </svg>
        </div>
        
        <!-- Loading Spinner Livewire (Katingal pas nuju narik data) -->
        <div wire:loading wire:target="search" class="absolute inset-y-0 right-0 flex items-center pr-4">
            <svg class="animate-spin h-5 w-5 text-ba-cyan" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
        </div>
    </div>

    <!-- Dropdown Hasil Pilarian -->
    @if(strlen($search) >= 2)
        <div x-show="open" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 translate-y-2"
             class="absolute z-50 w-full mt-3 bg-ba-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden font-secondary" style="display: none;">
            
            @if(count($results) > 0)
                <ul class="py-2">
                    @foreach($results as $manga)
                        <li>
                            <!-- Link nganggo SPA wire:navigate -->
                            <a href="{{ route('manga.show', $manga->slug) }}" wire:navigate @click="open = false" class="flex items-center px-4 py-3 hover:bg-ba-cream transition-colors group">
                                <img src="{{ $manga->jetpack_cover }}" class="w-10 h-14 object-cover rounded-lg shadow-sm mr-4" alt="">
                                <div>
                                    <h4 class="font-primary text-lg text-ba-text group-hover:text-ba-blue truncate">{{ $manga->title }}</h4>
                                    <p class="text-xs text-ba-muted">{{ $manga->author ?? 'Unknown' }}</p>
                                </div>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="px-4 py-6 text-sm text-ba-muted text-center flex flex-col items-center">
                    <svg class="w-8 h-8 mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Sorry, your search for "<strong>{{ $search }}</strong>" did not return any results.
                </div>
            @endif
        </div>
    @endif
</div>