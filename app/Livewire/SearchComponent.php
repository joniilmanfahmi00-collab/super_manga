<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Manga;

class SearchComponent extends Component
{
    public $search = '';

    public function render()
    {
        $results = [];

        // Pilari data upami ketikan tos langkung ti 2 karakter
        if (strlen($this->search) >= 2) {
            $results = Manga::where('title', 'like', '%' . $this->search . '%')
                            ->orderBy('created_at', 'desc')
                            ->limit(5) // Nampilkeun maksimal 5 daptar dropdown
                            ->get();
        }

        return view('livewire.search-component', [
            'results' => $results
        ]);
    }
}