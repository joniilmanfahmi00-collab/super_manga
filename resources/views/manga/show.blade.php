<x-layouts.app
    :title="'Read ' . $manga->title . ' Manga Online'"
    :description="'Read ' . $manga->title . ' manga online in English for free on SuperManga. Browse all available chapters and start reading now.'">
    
    <div class="space-y-6">

        <!-- 1. TOP CONTAINER: Info Utama Manga (Bento Box) -->
        <div class="bg-ba-white rounded-[2.5rem] p-6 md:p-8 shadow-[0_4px_25px_-4px_rgba(0,174,239,0.08)] border border-gray-50">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-start">
                
                <!-- Cover Manga -->
                <div class="md:col-span-4 lg:col-span-3">
                    <div class="aspect-3/4 rounded-3xl overflow-hidden shadow-lg border border-gray-100 relative group">
                        <img src="{{ $manga->jetpack_cover }}" alt="{{ $manga->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @if($manga->status)
                            <span class="absolute top-3 right-3 bg-ba-cyan/90 text-white text-xs font-bold px-3 py-1 rounded-full backdrop-blur-md shadow-sm">
                                {{ ucfirst($manga->status) }}
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Metadata & Sinopsis -->
                <div class="md:col-span-8 lg:col-span-9 flex flex-col h-full justify-between space-y-4">
                    <div>
                        <!-- Judul Manga (Font Borex) -->
                        <h1 class="font-secondary font-bold text-3xl md:text-4xl text-ba-text tracking-wide mb-2">
                            {{ $manga->title }}
                        </h1>
                        
                        <!-- Author -->
                        <p class="font-secondary text-ba-muted text-sm mb-4">
                            Author: <span class="text-ba-blue font-semibold">{{ $manga->author ?? 'Unknown' }}</span>
                        </p>

                        <!-- Tags / Genre Ngajajar -->
                        @if($manga->tags->count() > 0)
                            <div class="flex flex-wrap gap-2 mb-6">
                                @foreach($manga->tags as $tag)
                                    <span class="bg-ba-cream text-ba-cyan font-secondary text-xs font-medium px-3 py-1.5 rounded-xl border border-ba-cyan/10">
                                        #{{ $tag->name }}
                                    </span>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- Sinopsis / Deskripsi -->
                    <div class="bg-ba-cream/60 rounded-2xl p-5 border border-gray-100 font-secondary text-sm md:text-base text-ba-text/80 leading-relaxed max-h-48 overflow-y-auto">
                        <h3 class="font-primary text-lg text-ba-blue mb-1">Synopsis</h3>
                        <p>{{ $manga->description ?? 'Synopsis not available.' }}</p>
                    </div>
                </div>

            </div>
        </div>


        <!-- 2. ADSTERRA PLACEMENT (Container Luhur) -->
        <x-ads.adsterra placement="manga-detail-top" />


        <!-- 3. CHAPTER LIST CONTAINER -->
        <div class="bg-ba-white rounded-[2.5rem] p-6 md:p-8 shadow-[0_4px_25px_-4px_rgba(0,174,239,0.08)] border border-gray-50">
            <div class="flex items-center justify-between mb-6">
                <h2 class="font-primary text-2xl md:text-3xl text-ba-text flex items-center gap-2">
                    <svg class="w-6 h-6 text-ba-cyan" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                    Chapter List
                </h2>
                <span class="bg-ba-cream text-ba-muted font-secondary text-xs px-3 py-1.5 rounded-full">
                    Total: {{ $manga->chapters->count() }} Chapter
                </span>
            </div>

            <!-- List Chapter (Scrollable Box) -->
            <div class="max-h-450px overflow-y-auto pr-2 space-y-2 font-secondary">
                @forelse($manga->chapters as $chapter)
                    <a href="{{ route('manga.read', [$manga->slug, $chapter->slug]) }}" wire:navigate 
                       class="flex items-center justify-between p-4 rounded-2xl bg-ba-cream/40 hover:bg-ba-blue hover:text-white transition-all duration-300 group border border-transparent hover:border-ba-blue">
                        
                        <div class="flex items-center space-x-3">
                            <span class="w-8 h-8 rounded-xl bg-ba-white text-ba-blue group-hover:bg-white/20 group-hover:text-white flex items-center justify-center font-bold text-xs shadow-sm">
                                #
                            </span>
                            <div>
                                <span class="font-secondary font-semibold text-lg text-ba-text group-hover:text-white transition-colors">
                                    Chapter {{ $chapter->chapter_number }}
                                </span>
                                @if($chapter->title)
                                    <p class="text-xs text-ba-muted group-hover:text-ba-cream/80 truncate max-w-xs md:max-w-md">
                                        {{ $chapter->title }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        <!-- Ikon Panah -->
                        <div class="text-ba-muted group-hover:text-white transition-transform group-hover:translate-x-1">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </div>
                    </a>
                @empty
                    <div class="py-12 text-center text-ba-muted">
                        <p>No chapters available.</p>
                    </div>
                @endforelse
            </div>
        </div>


        <!-- 4. ADSTERRA PLACEMENT (Container Handap) -->
        <x-ads.adsterra placement="manga-detail-bottom" />


        <!-- 5. RELATED MANGA CONTAINER -->
        @if($relatedMangas->count() > 0)
            <div class="mt-10">
                <div class="flex items-center justify-between mb-6 px-2">
                    <h2 class="font-primary text-2xl md:text-3xl text-ba-text flex items-center gap-2">
                        <svg class="w-6 h-6 text-ba-cyan" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                        </svg>
                        Related Manga
                    </h2>
                </div>

                <!-- Grid Kartu Manga -->
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 md:gap-6">
                    @foreach($relatedMangas as $rmanga)
                        <x-manga-card :manga="$rmanga" />
                    @endforeach
                </div>
            </div>
        @endif

    </div>

</x-layouts.app>