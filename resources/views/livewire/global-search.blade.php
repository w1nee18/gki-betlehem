<div class="topbar-search search-livewire-wrapper" x-data="{ open: false }" @click.outside="open = false">
    <i class="fas fa-search search-icon"></i>
    <input
        wire:model.live.debounce.400ms="search"
        type="text"
        placeholder="Cari di dashboard..."
        class="search-input"
        @focus="open = true"
        @input="open = true"
        autocomplete="off"
    >

    {{-- Loading state --}}
    <div wire:loading wire:target="search" class="search-loading-spinner">
        <i class="fas fa-spinner fa-spin"></i>
    </div>

    {{-- Dropdown Hasil --}}
    @if(strlen(trim($search)) >= 2)
        <div class="search-dropdown" x-show="open" x-transition:enter="search-transition-enter"
             x-transition:enter-start="search-transition-enter-start"
             x-transition:enter-end="search-transition-enter-end">

            <div wire:loading wire:target="search" class="search-dropdown-loading">
                <i class="fas fa-spinner fa-spin"></i> Mencari...
            </div>

            <div wire:loading.remove wire:target="search">
                @php $results = $this->results; @endphp

                @if(count($results) === 0)
                    {{-- Empty State --}}
                    <div class="search-empty-state">
                        <i class="fas fa-search-minus"></i>
                        <p>Data tidak ditemukan untuk "<strong>{{ $search }}</strong>"</p>
                    </div>
                @else
                    @php
                        $grouped = collect($results)->groupBy('category');
                    @endphp

                    @foreach($grouped as $category => $items)
                        <div class="search-category-label">{{ $category }}</div>
                        @foreach($items as $item)
                            <a href="{{ $item['url'] }}" class="search-result-item" wire:navigate>
                                <span class="search-result-icon">{{ $item['icon'] }}</span>
                                <div class="search-result-text">
                                    <span class="search-result-title">{{ $item['title'] }}</span>
                                    <span class="search-result-subtitle">{{ $item['subtitle'] }}</span>
                                </div>
                                <i class="fas fa-arrow-right search-result-arrow"></i>
                            </a>
                        @endforeach
                    @endforeach

                    <div class="search-dropdown-footer">
                        <span>{{ count($results) }} hasil ditemukan</span>
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>
