@php($mobileCompact = $isCompact())

<div {{ $getExtraAttributeBag()->class(['flex flex-col', 'gap-3' => ! $mobileCompact, 'gap-2' => $mobileCompact]) }}>
    @foreach ($getCards() as $card)
        <div @class(['rounded-xl border border-gray-200 bg-gray-50 shadow-sm dark:border-white/10 dark:bg-white/5', 'p-4' => ! $mobileCompact, 'px-3 py-2.5' => $mobileCompact])>
            {{-- Empty $mobileAttributes: the entry's attribute bag is already rendered
                 on this view's root and must not be re-applied to every inner stack. --}}
            @include('filament-mobile-table::mobile-lines', [
                'mobileLines' => $card['lines'],
                'mobileAlignEnd' => false,
                'mobileContainerClass' => '',
                'mobileInCard' => true,
                'mobileAttributes' => new \Illuminate\View\ComponentAttributeBag,
            ])

            @if (filled($card['links']))
                <div @class(['flex flex-wrap gap-x-4 gap-y-2 border-t border-gray-200 dark:border-white/10', 'mt-3 pt-3' => ! $mobileCompact, 'mt-2 pt-2' => $mobileCompact])>
                    @foreach ($card['links'] as $link)
                        @php($linkClass = 'inline-flex items-center gap-1 text-sm font-medium text-primary-600 transition hover:text-primary-500 dark:text-primary-400 dark:hover:text-primary-300')
                        @if (filled($link['action'] ?? null))
                            <button type="button" wire:click="mountAction(@js($link['action']), @js($link['arguments'] ?? []))" class="{{ $linkClass }}">
                                <x-filament::icon :icon="$link['icon'] ?? 'heroicon-o-paper-clip'" class="h-4 w-4" />
                                {{ $link['label'] }}
                            </button>
                        @else
                            <a href="{{ $link['url'] }}" target="{{ $link['target'] ?? '_blank' }}" class="{{ $linkClass }}">
                                <x-filament::icon :icon="$link['icon'] ?? 'heroicon-o-paper-clip'" class="h-4 w-4" />
                                {{ $link['label'] }}
                            </a>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>
    @endforeach
</div>
