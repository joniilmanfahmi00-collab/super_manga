<?php

namespace App\Http\Controllers;

use App\Models\Manga;
use App\Models\Chapter;
use Illuminate\Http\Request;

class MangaController extends Controller
{
    // Fungsi kanggo nampilkeun Halaman Detail Manga (Daptar Chapter & Info)
    public function show(Manga $manga)
    {
        // Eager load chapter sareng tag
        $manga->load(['chapters' => function ($query) {
            $query->orderBy('chapter_number', 'desc'); // Chapter panganyarna di luhur
        }, 'tags']);

        // Narik 5 manga séjénna kanggo rekomendasi (Related Manga)
        $relatedMangas = Manga::where('id', '!=', $manga->id)
            ->inRandomOrder()
            ->limit(5)
            ->get();

        return view('manga.show', compact('manga', 'relatedMangas'));
    }

    // Fungsi kanggo nampilkeun Halaman Maca (Gambar-gambar ti Chapter)
    public function read(Manga $manga, $chapterSlug)
    {
        // Narik data chapter nu nuju dibuka
        $chapter = $manga->chapters()->where('slug', $chapterSlug)->firstOrFail();

        // Narik Chapter Sateuacana & Saparantosna
        $prevChapter = $manga->chapters()
            ->where('chapter_number', '<', $chapter->chapter_number)
            ->orderBy('chapter_number', 'desc')
            ->first();

        $nextChapter = $manga->chapters()
            ->where('chapter_number', '>', $chapter->chapter_number)
            ->orderBy('chapter_number', 'asc')
            ->first();

        // Narik Rekomendasi Manga di Panghandapna
        $relatedMangas = Manga::where('id', '!=', $manga->id)
            ->inRandomOrder()
            ->limit(5)
            ->get();

        return view('manga.read', compact('manga', 'chapter', 'prevChapter', 'nextChapter', 'relatedMangas'));
    }

    // Halaman Daftar Sadaya Manga (Collection/Directory)
    public function collection(Request $request)
    {
        $mangas = Manga::latest()->paginate(18);
        return view('manga.collection', compact('mangas'));
    }

    // Halaman Bookmark (Disimpen dina LocalStorage / Cookie pangguna)
    public function bookmark()
    {
        return view('manga.bookmark');
    }

    // Halaman Pencarian Manga
    public function search(Request $request)
    {
        $query = $request->input('q');
        
        $mangas = Manga::where('title', 'LIKE', "%{$query}%")
            ->orWhere('description', 'LIKE', "%{$query}%")
            ->paginate(12);

        return view('manga.search', compact('mangas', 'query'));
    }
}