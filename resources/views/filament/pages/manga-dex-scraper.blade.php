<x-filament-panels::page>
    <div class="space-y-4">
        
        <!-- Judul luhureun kotak terminal -->
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-bold">Terminal Output</h2>
            <div wire:loading wire:target="loadLogs" class="text-sm text-primary-500 animate-pulse">
                Nuju sinkronisasi log...
            </div>
        </div>

        <!-- Kotak Terminal -->
        <div 
            wire:poll.2s="loadLogs" 
            x-data="{}"
            x-init="
                // Otomatis scroll ka handap pami aya log anyar
                $watch('$wire.logs', () => {
                    $el.scrollTop = $el.scrollHeight;
                })
            "
            class="w-full h-[500px] p-4 bg-gray-900 border border-gray-700 rounded-lg shadow-inner overflow-y-auto font-mono text-sm text-green-400 whitespace-pre-wrap"
        >{{ $logs }}</div>

    </div>
</x-filament-panels::page>