<x-layouts.app title="404 - Halaman Teu Kapendak">
    <div class="min-h-[60vh] flex flex-col items-center justify-center text-center p-6">
        <!-- Bento Card 404 Container -->
        <div class="bg-ba-white p-8 md:p-12 rounded-[2.5rem] shadow-[0_10px_30px_-5px_rgba(0,174,239,0.1)] border border-gray-100 max-w-lg w-full space-y-6">
            
            <!-- Badge / Icon 404 -->
            <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-ba-cream text-ba-cyan text-4xl font-secondary font-bold shadow-inner mx-auto">
                404
            </div>

            <!-- Teks Pesan -->
            <div class="space-y-2">
                <h1 class="font-primary text-2xl md:text-3xl text-ba-text">
                    Your page or chapter is not found.
                </h1>
                <p class="font-secondary text-sm text-ba-muted leading-relaxed">
                    The page or chapter you are looking for is not available or has been moved.
                </p>
            </div>

            <!-- Tombol Mulang ka Homepage -->
            <div class="pt-6">
                <a href="{{ url('/') }}" wire:navigate 
                   class="inline-flex items-center justify-center gap-2 px-9 py-6 bg-ba-blue hover:bg-ba-cyan text-white font-secondary rounded-2xl shadow-md hover:shadow-lg transition-all duration-200 w-full sm:w-auto">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Homepage
                </a>
            </div>

        </div>
    </div>
</x-layouts.app>