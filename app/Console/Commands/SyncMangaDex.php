<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use App\Jobs\GenerateSitemapJob;
use App\Models\Manga;
use App\Models\Chapter;
use App\Models\Tag;

class SyncMangaDex extends Command
{
    // KOREKSI 1: Signature disaluyukeun sareng format form Filament
    protected $signature = 'mangadex:sync {--lang=id} {--limit=20}';
    protected $description = 'Sync data manga sareng chapter langsung ti API MangaDex';

    public function handle()
    {
        // KOREKSI 2: Cara nyandak nilai diganti janten option()
        $lang = $this->option('lang');
        $limitData = (int) $this->option('limit'); 

        $this->info("[WORKER] Ngawitan narik {$limitData} data Manga ti MangaDex (Basa: {$lang})...");

        $page = 0;
        $totalRows = 1;

        // API MangaDex maksimal limit per request nyaeta 100.
        // Pami Aa ngasupkeun limit di Filament 20, urang langsung set wéh limit API na 20.
        $limit = $limitData > 100 ? 100 : $limitData; 

        while (true) {
            $offset = $page * $limit;

            if ($offset >= $totalRows || $offset >= $limitData) {
                $this->info("🎉 Target {$limitData} Manga tos beres diproses!");
                break;
            }

            $this->info("\n📦 Nuju narik data... (Offset: {$offset})...");

            $response = Http::timeout(20)->get('https://api.mangadex.org/manga', [
                'limit' => $limit,
                'offset' => $offset,
                'order' => ['updatedAt' => 'desc'],
                'includes' => ['cover_art', 'author'],
                'availableTranslatedLanguage' => [$lang],
            ]);

            if (!$response->successful()) {
                $this->error("[ERROR] Gagal nyambung ka MangaDex: Status " . $response->status());
                sleep(5);
                continue;
            }

            $resData = $response->json();
            $totalRows = $resData['total'] ?? 0;
            $mangas = $resData['data'] ?? [];

            if (empty($mangas)) {
                $this->warn("⚠️ Data Manga tos béak dina offset ieu, proses eureun.");
                break;
            }

            foreach ($mangas as $m) {
                $mangaId = $m['id'];
                $attr = $m['attributes'];

                $title = $attr['title'][$lang] ?? reset($attr['title']) ?? 'Untitled';
                $desc = $attr['description'][$lang] ?? (reset($attr['description']) ?: null);

                $coverFileName = null;
                foreach ($m['relationships'] ?? [] as $rel) {
                    if ($rel['type'] === 'cover_art' && isset($rel['attributes']['fileName'])) {
                        $coverFileName = $rel['attributes']['fileName'];
                    }
                }
                $coverUrl = $coverFileName ? "https://uploads.mangadex.org/covers/{$mangaId}/{$coverFileName}" : null;

                $authorName = null;
                foreach ($m['relationships'] ?? [] as $rel) {
                    if ($rel['type'] === 'author' && isset($rel['attributes']['name'])) {
                        $authorName = $rel['attributes']['name'];
                        break;
                    }
                }

                $manga = Manga::updateOrCreate(
                    ['id' => $mangaId],
                    [
                        'title'       => $title,
                        'slug'        => Str::slug($title) ?: "manga-{$mangaId}",
                        'author'      => $authorName,
                        'description' => $desc,
                        'cover_url'   => $coverUrl,
                        'status'      => $attr['status'] ?? null,
                    ]
                );

                $tagIds = [];
                foreach ($m['relationships'] ?? [] as $rel) {
                    if ($rel['type'] === 'tag') {
                        $tagId = $rel['id'];
                        $tagName = $rel['attributes']['name']['en'] ?? 'Unknown';

                        $tag = Tag::updateOrCreate(
                            ['id' => $tagId],
                            [
                                'name' => $tagName,
                                'slug' => Str::slug($tagName),
                            ]
                        );

                        $tagIds[] = $tagId; 
                    }
                }

                if (!empty($tagIds)) {
                    $manga->tags()->sync($tagIds);
                }

                $this->info("🔍 Mariksa chapter kanggo Manga: {$title}...");
                $this->fetchAndSaveChapters($manga, $lang);

                sleep(1); 
            }

            $page++;
            sleep(3);
        }

        $this->info("[WORKER] Prosés sinkronisasi sadayana réngsé!");
    }

    private function fetchAndSaveChapters(Manga $manga, string $lang)
    {
        $mangaId = $manga->id;

        $response = Http::timeout(15)->get('https://api.mangadex.org/chapter', [
            'manga'              => $mangaId,
            'translatedLanguage' => [$lang],
            'order'              => ['chapter' => 'asc'],
            'limit'              => 40,
        ]);

        if (!$response->successful()) {
            $this->error("   [ERROR] Gagal narik daptar chapter kanggo manga {$mangaId}");
            return;
        }

        $chapters = $response->json('data') ?? [];

        foreach ($chapters as $c) {
            $chapterId = $c['id'];
            $attr = $c['attributes'];

            if (Chapter::where('id', $chapterId)->exists()) {
                $this->line("   ⏭️ Chapter " . ($attr['chapter'] ?? '') . " tos aya, dilewat...");
                continue;
            }

            $imgURLs = $this->getChapterImages($chapterId);
            if ($imgURLs === null) {
                $this->error("   [ERROR] Gagal narik gambar kanggo Chapter " . ($attr['chapter'] ?? ''));
                continue;
            }

            $chNum = $attr['chapter'] ?? '0';
            $shortId = substr($chapterId, 0, 8); 
            
            $slug = Str::slug("{$manga->slug}-chapter-{$chNum}") . "-{$shortId}";

            Chapter::updateOrCreate(
                ['id' => $chapterId],
                [
                    'manga_id'       => $mangaId,
                    'chapter_number' => $chNum,
                    'title'          => $attr['title'] ?? null,
                    'slug'           => $slug,
                    'images_data'    => $imgURLs,
                ]
            );

            $this->info("   ✅ Chapter {$chNum} ({$manga->title}) berhasil disimpen!");

            usleep(300000);
            
            // KOREKSI 3: Anggo dispatch() biasa kanggo command/queue
            GenerateSitemapJob::dispatch();
        }
    }

    private function getChapterImages(string $chapterId): ?array
    {
        // ... (Fungsi ieu tos leres pisan, teu kedah dirobah) ...
        $response = Http::timeout(15)->get("https://api.mangadex.org/at-home/server/{$chapterId}");

        if (!$response->successful()) {
            return null;
        }

        $atHome = $response->json();
        $baseUrl = $atHome['baseUrl'] ?? '';
        $hash = $atHome['chapter']['hash'] ?? '';
        $files = $atHome['chapter']['data'] ?? [];

        if (!$baseUrl || !$hash) {
            return null;
        }

        $fullURLs = [];
        foreach ($files as $filename) {
            $fullURLs[] = "{$baseUrl}/data/{$hash}/{$filename}";
        }

        return $fullURLs;
    }

    private function catetLog(string $pesan, string $tipe = 'info')
    {
        $waktos = now()->format('Y-m-d H:i:s');
        $teksLog = "[{$waktos}] {$pesan}";

        // Tampilkeun ogé di terminal aslina (bisi nuju debug manual)
        if ($tipe === 'error') {
            $this->error($pesan);
        } elseif ($tipe === 'warn') {
            $this->warn($pesan);
        } else {
            $this->info($pesan);
        }

        // Simpen kana file améh kabaca ku dasbor Filament
        file_put_contents(storage_path('logs/scraper.log'), $teksLog . PHP_EOL, FILE_APPEND);
    }
}