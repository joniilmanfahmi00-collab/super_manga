<nav class="flex items-center gap-6 font-primary text-ba-text">
    <a href="{{ route('home') }}" wire:navigate class="{{ request()->routeIs('home') ? 'text-ba-cyan font-bold' : 'hover:text-ba-cyan' }}">Home</a>
    <a href="{{ route('collection') }}" wire:navigate class="{{ request()->routeIs('collection') ? 'text-ba-cyan font-bold' : 'hover:text-ba-cyan' }}">Collection</a>
    <a href="{{ route('bookmark') }}" wire:navigate class="{{ request()->routeIs('bookmark') ? 'text-ba-cyan font-bold' : 'hover:text-ba-cyan' }}">Bookmark</a>
</nav>