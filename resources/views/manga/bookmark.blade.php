<x-layouts.app title="Bookmark - SuperManga">

    <!-- Bungkus ku x-data Alpine.js kanggo ngolah LocalStorage -->
    <div class="space-y-6" x-data="bookmarkManager()">

        <!-- Header Title Bento Box -->
        <div class="bg-ba-white rounded-3xl p-6 shadow-[0_4px_25px_-4px_rgba(0,174,239,0.08)] border border-gray-50 flex flex-col md:flex-row items-center justify-between gap-4">
            <h1 class="font-primary text-2xl md:text-3xl text-ba-text flex items-center gap-3">
                <div class="p-2 bg-ba-cream rounded-xl text-ba-blue">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                    </svg>
                </div>
                Bookmark 
            </h1>
            
            <div class="font-secondary text-sm text-ba-muted bg-ba-cream px-4 py-2 rounded-xl">
                Total: <span class="font-bold text-ba-blue" x-text="bookmarks.length">0</span> title
            </div>
        </div>

        <!-- Grid Manga Bookmark -->
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4 md:gap-6">
            
            <!-- Looping data ti LocalStorage ngagunakeun Alpine -->
            <template x-for="manga in bookmarks" :key="manga.slug">
                <div class="group relative bg-ba-white rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 border border-gray-50">
                    
                    <!-- Cover Image -->
                    <a :href="'/manga/' + manga.slug" class="block aspect-[3/4] overflow-hidden">
                        <img :src="manga.cover" :alt="manga.title" 
                             class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">
                    </a>

                    <!-- Manga Info -->
                    <div class="p-3">
                        <a :href="'/manga/' + manga.slug">
                            <h3 class="font-primary text-ba-text text-sm font-bold line-clamp-2 group-hover:text-ba-cyan transition-colors" x-text="manga.title"></h3>
                        </a>
                        <p class="font-secondary text-xs text-ba-muted mt-1 truncate" x-text="'Ch. ' + manga.latest_chapter"></p>
                    </div>

                    <!-- Tombol Hapus Bookmark (Absolute posisi di katuhu luhur) -->
                    <button @click="removeBookmark(manga.slug)" 
                            class="absolute top-2 right-2 p-1.5 bg-white/90 backdrop-blur-sm text-red-500 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity hover:bg-red-50 hover:text-red-600 shadow-sm"
                            title="Hapus ti Bookmark">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </div>
            </template>

            <!-- Tampilan upami Bookmark Kosong -->
            <div x-show="bookmarks.length === 0" style="display: none;" class="col-span-full py-16 text-center">
                <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-ba-cream text-ba-muted mb-4">
                    <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                    </svg>
                </div>
                <p class="font-secondary text-lg text-ba-text font-bold mb-2">No bookmarked manga found.</p>
                <p class="font-secondary text-sm text-ba-muted mb-4">You haven't bookmarked any manga yet.</p>
                <a href="{{ route('collection') }}" wire:navigate class="inline-block px-6 py-2 bg-ba-blue hover:bg-ba-cyan text-white font-primary rounded-xl transition-colors">
                    Milari Manga
                </a>
            </div>

        </div>

    </div>

    <!-- Script Alpine.js Manager -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('bookmarkManager', () => ({
                bookmarks: [],
                
                init() {
                    // Narik data ti LocalStorage pas halaman dibuka
                    this.loadBookmarks();
                },
                
                loadBookmarks() {
                    const stored = localStorage.getItem('supermanga_bookmarks');
                    this.bookmarks = stored ? JSON.parse(stored) : [];
                },
                
                removeBookmark(slug) {
                    // Filter / hapus manga dumasar slug
                    this.bookmarks = this.bookmarks.filter(manga => manga.slug !== slug);
                    // Update LocalStorage
                    localStorage.setItem('supermanga_bookmarks', JSON.stringify(this.bookmarks));
                }
            }))
        })
    </script>

</x-layouts.app>