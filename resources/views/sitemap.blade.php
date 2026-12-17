<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <!-- Halaman Utama / Homepage -->
    <url>
        <loc>{{ url('/') }}</loc>
        <lastmod>{{ now()->tz('UTC')->toAtomString() }}</lastmod>
        <changefreq>daily</changefreq>
        <priority>1.0</priority>
    </url>

    <!-- Halaman Detail Manga -->
    @foreach($mangas as $manga)
    <url>
        <loc>{{ route('manga.show', $manga->slug) }}</loc>
        <lastmod>{{ $manga->updated_at->tz('UTC')->toAtomString() }}</lastmod>
        <changefreq>daily</changefreq>
        <priority>0.8</priority>
    </url>
    @endforeach

    <!-- Halaman Baca Chapter -->
    @foreach($chapters as $chapter)
    <url>
        <loc>{{ route('manga.read', [$chapter->manga->slug, $chapter->slug]) }}</loc>
        <lastmod>{{ $chapter->updated_at->tz('UTC')->toAtomString() }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.6</priority>
    </url>
    @endforeach
</urlset>