<x-layouts.app title="Koleksi Manga - SuperManga">

    <div class="space-y-6">

        <!-- Header Title Bento Box -->
        <div class="bg-ba-white rounded-3xl p-6 shadow-[0_4px_25px_-4px_rgba(0,174,239,0.08)] border border-gray-50 flex flex-col md:flex-row items-center justify-between gap-4">
            <h1 class="font-primary text-2xl md:text-3xl text-ba-text flex items-center gap-2">
                <svg class="w-7 h-7 text-ba-cyan" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                </svg>
                All Manga Collection
            </h1>
            
            <div class="font-secondary text-sm text-ba-muted bg-ba-cream px-4 py-2 rounded-xl">
                Total: <span class="font-bold text-ba-blue">{{ $mangas->total() }}</span> Title
            </div>
        </div>

        <!-- Grid Manga Collection -->
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4 md:gap-6">
            @forelse($mangas as $manga)
                <x-manga-card :manga="$manga" />
            @empty
                <div class="col-span-full py-16 text-center">
                    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-ba-cream text-ba-muted mb-4">
                        <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                    </div>
                    <p class="font-secondary text-lg text-ba-muted">Manga Collection is not Found.</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination Laravel -->
        <div class="pt-6 font-secondary">
            {{ $mangas->links() }}
        </div>

    </div>

</x-layouts.app>