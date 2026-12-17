<?php

namespace App\Jobs;

use App\Models\Manga;
use App\Models\Chapter;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\File;

class GenerateSitemapJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        // Narik data manga (hanya kolom nu dipatut améh enteng memory)
        $mangas = Manga::select('slug', 'updated_at')->get();

        // Narik data chapter anyar (limit améh tetep wuz-wuz)
        $chapters = Chapter::with('manga:id,slug')
            ->select('id', 'manga_id', 'slug', 'updated_at')
            ->latest('updated_at')
            ->limit(10000) 
            ->get();

        // Render view sitemap janten string XML
        $content = view('sitemap', compact('mangas', 'chapters'))->render();

        // Simpen langsung ka root folder public/sitemap.xml
        File::put(public_path('sitemap.xml'), $content);
    }
}
