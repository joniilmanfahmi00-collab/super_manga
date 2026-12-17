<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Illuminate\Support\Facades\Artisan;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\File;

class MangaDexScraper extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-cloud-arrow-down';
    protected static ?string $navigationLabel = 'Manga Scraper';
    protected static ?string $navigationGroup = 'System Tools';
    protected static ?string $title = 'Control Panel MangaDex';

    protected static string $view = 'filament.pages.manga-dex-scraper';

    // Variabel kanggo nampung eusi log
    public string $logs = '';

    public function mount()
    {
        $this->loadLogs();
    }

    // Fungsi maca file log ti storage
    public function loadLogs()
    {
        $logPath = storage_path('logs/scraper.log');
        if (File::exists($logPath)) {
            $this->logs = File::get($logPath);
        } else {
            $this->logs = ">_ Ngantosan prosés sekrepan dimimitian...\n";
        }
    }

    // Fungsi ngabersihkeun layar terminal
    public function clearLogs()
    {
        $logPath = storage_path('logs/scraper.log');
        if (File::exists($logPath)) {
            File::delete($logPath);
        }
        $this->logs = ">_ Log tos dibersihkeun.\n";
        Notification::make()->title('Log Beresih')->success()->send();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('clearLogAction')
                ->label('Bersihkeun Terminal')
                ->icon('heroicon-o-trash')
                ->color('danger')
                ->action(fn () => $this->clearLogs()),

            Action::make('runScraper')
                ->label('Mulai Sekrepan MangaDex')
                ->icon('heroicon-o-play')
                ->color('success')
                ->form([
                    Select::make('language')
                        ->label('Pilih Bahasa')
                        ->options(['id' => 'Bahasa Indonesia (id)', 'en' => 'English (en)'])
                        ->default('id')
                        ->required(),

                    TextInput::make('limit')
                        ->label('Watesan Jumlah Manga')
                        ->numeric()
                        ->default(20)
                        ->required(),
                ])
                ->action(function (array $data) {
                    // Tulis log awal sateuacan asup queue
                    $awal = "[" . now()->format('Y-m-d H:i:s') . "] ===================================\n";
                    $awal .= "[" . now()->format('Y-m-d H:i:s') . "] Memulai Queue (Limit: {$data['limit']}, Basa: {$data['language']})...\n";
                    File::append(storage_path('logs/scraper.log'), $awal);

                    Artisan::queue('mangadex:sync', [
                        '--lang' => $data['language'],
                        '--limit' => $data['limit'],
                    ]);

                    Notification::make()->title('Proses Sekrepan Dikawitan!')->success()->send();
                }),
        ];
    }
}