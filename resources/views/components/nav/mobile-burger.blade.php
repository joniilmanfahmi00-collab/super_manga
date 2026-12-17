<div x-data="{ open: false }">
    <!-- Tombol Burger -->
    <button @click="open = true" class="text-ba-blue hover:text-ba-cyan focus:outline-none transition-colors">
        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
    </button>

    <!-- Pindahkeun elemen ieu langsung kana tag <body> nganggo x-teleport -->
    <template x-teleport="body">
        <div x-show="open" style="display: none;" class="relative z-100">
            
            <!-- Overlay Transparan (Background Hideung/Blur) -->
            <div x-show="open" 
                 x-transition.opacity.duration.300ms
                 @click="open = false" 
                 class="fixed inset-0 bg-ba-text/20 backdrop-blur-sm">
            </div>

            <!-- Sidebar Mobile Panel -->
            <div x-show="open" 
                 x-transition:enter="transition ease-out duration-300 transform"
                 x-transition:enter-start="translate-x-full"
                 x-transition:enter-end="translate-x-0"
                 x-transition:leave="transition ease-in duration-200 transform"
                 x-transition:leave-start="translate-x-0"
                 x-transition:leave-end="translate-x-full"
                 class="fixed inset-y-0 right-0 w-[80%] max-w-sm bg-ba-white shadow-[-10px_0_30px_rgba(0,174,239,0.15)] flex flex-col h-full overflow-y-auto rounded-l-3xl">
                
                <!-- Header Sidebar (Judul & Tombol Close) -->
                <div class="flex items-center justify-between p-6 border-b border-gray-50">
                    <span class="font-primary text-2xl text-ba-blue">Menu Utama</span>
                    <button @click="open = false" class="text-ba-muted hover:text-white hover:bg-ba-cyan bg-ba-cream p-2 rounded-full transition-colors">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <!-- Link Navigasi -->
                <div class="flex flex-col p-6 space-y-2 font-primary text-xl flex-grow">
                    <a href="{{ route('home') }}" wire:navigate class="{{ request()->routeIs('home') ? 'text-ba-cyan font-bold' : 'hover:text-ba-cyan' }}">Home</a>
                    <a href="{{ route('collection') }}" wire:navigate class="{{ request()->routeIs('collection') ? 'text-ba-cyan font-bold' : 'hover:text-ba-cyan' }}">Collection</a>
                    <a href="{{ route('bookmark') }}" wire:navigate class="{{ request()->routeIs('bookmark') ? 'text-ba-cyan font-bold' : 'hover:text-ba-cyan' }}">Bookmark</a>
                </div>
                
                <!-- Bagian Pilarian di Halaman Handap Sidebar -->
                <div class="p-6 bg-ba-cream/50 mt-auto rounded-bl-3xl border-t border-gray-50">
                    @livewire('search-component')
                </div>

            </div>
        </div>
    </template>
</div>