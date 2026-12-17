<!-- Manggil file layout utama -->
<x-layouts.app title="Read latest manga updates in English FREE" description="Read the latest manga updates in English with subtitles for free on SuperManga. Explore a wide range of manga titles and enjoy the newest chapters online.">
    
    <!-- Hero Section / Header Bento Box -->
    <div class="mb-8">
        <div class="bg-ba-blue rounded-4xl p-8 md:p-10 text-white shadow-[0_8px_30px_-4px_rgba(31,136,233,0.3)] relative overflow-hidden">
            <!-- Konten Hero -->
            <div class="relative z-10 max-w-2xl">
                <h1 class="font-primary text-4xl md:text-5xl mb-3 tracking-wide">
                    Recent Manga <span class="text-ba-cyan">Collection's</span>
                </h1>
                <p class="font-secondary text-ba-cream/90 text-lg text-justify leading-relaxed">
                    Welcome to SuperManga, your ultimate destination for the latest manga releases! Explore our extensive collection of manga titles, from action-packed adventures to heartwarming romances. Stay up-to-date with the newest chapters and immerse yourself in captivating stories that will keep you coming back for more.
                </p>
            </div>
            
            <!-- Ornamen Dekorasi Gaya Anime (Bunderan Blur) -->
            <div class="absolute -top-10 -right-10 w-64 h-64 bg-ba-cyan rounded-full mix-blend-multiply filter blur-3xl opacity-50"></div>
            <div class="absolute -bottom-20 right-20 w-48 h-48 bg-white rounded-full mix-blend-overlay filter blur-2xl opacity-20"></div>
        </div>
    </div>

    <!-- Judul Bagian -->
    <div class="flex items-center justify-between mb-6 px-2">
        <h2 class="font-primary text-3xl text-ba-text flex items-center gap-2">
            <svg class="w-6 h-6 text-ba-cyan" fill="currentColor" viewBox="0 0 20 20"><path d="M5 4a2 2 0 012-2h6a2 2 0 012 2v14l-5-2.5L5 18V4z"></path></svg>
            Recent Updates
        </h2>
    </div>

    <!-- Bento Grid Container -->
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 md:gap-6">
        @forelse ($mangas as $manga)
            <!-- Manggil Komponen Manga Card anu didamel sateuacana -->
            <x-manga-card :manga="$manga" />
        @empty
            <div class="col-span-full py-12 text-center text-ba-muted font-secondary">
                <p class="text-lg">No recent manga updates available.</p>
                <p class="text-sm">Please check back later for new releases.</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-10 font-secondary">
        {{ $mangas->links() }}
    </div>

</x-layouts.app>