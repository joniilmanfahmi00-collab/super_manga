<x-layouts.app :title="'Chapter ' . $chapter->chapter_number . ' - ' . $manga->title" :description="'Read Chapter ' . $chapter->chapter_number . ' of ' . $manga->title . ' in English with subtitles for free on SuperManga.'">

    <div class="max-w-4xl mx-auto space-y-6">

        <!-- Header Navigasi Chapter & Breadcrumb -->
        <div class="bg-ba-white rounded-3xl p-6 shadow-[0_4px_20px_-4px_rgba(0,174,239,0.08)] border border-gray-50 flex flex-col md:flex-row items-center justify-between gap-4">
            <div>
                <a href="{{ route('manga.show', $manga->slug) }}" wire:navigate class="text-xs font-secondary text-ba-blue hover:underline flex items-center gap-1 mb-1">
                    ← Back to Manga
                </a>
                <h1 class="font-secondary font-bold text-2xl text-ba-text">
                    {{ $manga->title }} - <span class="text-ba-cyan">Ch. {{ $chapter->chapter_number }}</span>
                </h1>
            </div>

            <!-- Selector Dropdown Quick Switch Chapter -->
            <div class="w-full md:w-auto font-secondary">
                <select onchange="if (this.value) window.location.href=this.value" 
                        class="w-full bg-ba-cream text-ba-text border-2 border-transparent focus:border-ba-cyan rounded-2xl px-4 py-2 text-sm font-semibold outline-none cursor-pointer">
                    @foreach($manga->chapters->sortByDesc('chapter_number') as $c)
                        <option value="{{ route('manga.read', [$manga->slug, $c->slug]) }}" {{ $c->id === $chapter->id ? 'selected' : '' }}>
                            Chapter {{ $c->chapter_number }} {{ $c->title ? '- '.$c->title : '' }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Iklan Adsterra Luhureun Gambar -->
        <x-ads.adsterra placement="read-top" />

        <!-- Webtoon Reader Area (Vertical Scroll) -->
        <div class="bg-ba-white rounded-[2.5rem] p-2 md:p-4 shadow-[0_4px_25px_-4px_rgba(0,174,239,0.08)] border border-gray-50 overflow-hidden flex flex-col items-center">
            
            @forelse($chapter->jetpack_images as $index => $pageUrl)
            <div class="w-full max-w-2xl my-0.5 relative">
                <img src="{{ $pageUrl }}" 
                    alt="Halaman {{ $index + 1 }}" 
                    loading="lazy" 
                    class="w-full h-auto block rounded-md shadow-sm select-none pointer-events-none">
            </div>

                <!-- Nyelapkeun iklan Adsterra di tengah-tengah halaman maca (Misalna di lembar ka-5) -->
                @if($index === 4)
                    <div class="w-full my-4">
                        <x-ads.adsterra placement="read-middle" />
                    </div>
                @endif
            @empty
                <div class="py-16 text-center text-ba-muted font-secondary">
                    <p class="text-lg">Sorry, no chapters are available.</p>
                </div>
            @endforelse

        </div>

        <!-- Tombol Navigasi Chapter (Prev / Next) -->
        <div class="grid grid-cols-2 gap-4 font-secondary text-lg">
            @if($prevChapter)
                <a href="{{ route('manga.read', [$manga->slug, $prevChapter->slug]) }}" wire:navigate 
                   class="bg-ba-white hover:bg-ba-cream text-ba-text p-4 rounded-2xl border border-gray-100 flex items-center justify-center gap-2 transition-all shadow-sm group">
                    <span class="group-hover:-translate-x-1 transition-transform">←</span> Chapter {{ $prevChapter->chapter_number }}
                </a>
            @else
                <div class="bg-ba-cream/50 text-ba-muted p-4 rounded-2xl text-center text-sm font-secondary flex items-center justify-center">
                    No Previous Chapter
                </div>
            @endif

            @if($nextChapter)
                <a href="{{ route('manga.read', [$manga->slug, $nextChapter->slug]) }}" wire:navigate 
                   class="bg-ba-blue hover:bg-ba-cyan text-white p-4 rounded-2xl flex items-center justify-center gap-2 transition-all shadow-md group">
                    Chapter {{ $nextChapter->chapter_number }} <span class="group-hover:translate-x-1 transition-transform">→</span>
                </a>
            @else
                <div class="bg-ba-cream/50 text-ba-muted p-4 rounded-2xl text-center text-sm font-secondary flex items-center justify-center">
                    Finished Chapter
                </div>
            @endif
        </div>

        <!-- Iklan Adsterra Handapeun Tombol Navigasi -->
        <x-ads.adsterra placement="read-bottom" />

        <!-- Related Manga Section (Panghandapna) -->
        @if($relatedMangas->count() > 0)
            <div class="pt-8 border-t border-gray-100">
                <div class="flex items-center justify-between mb-6 px-2">
                    <h2 class="font-primary text-2xl text-ba-text flex items-center gap-2">
                        <svg class="w-6 h-6 text-ba-cyan" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                        Related Manga
                    </h2>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4">
                    @foreach($relatedMangas as $rmanga)
                        <x-manga-card :manga="$rmanga" />
                    @endforeach
                </div>
            </div>
        @endif

    </div>

    <x-ads.adsterra placement="popup" />

</x-layouts.app>