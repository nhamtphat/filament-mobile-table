<div {{ $getExtraAttributeBag()->class(['flex flex-col gap-3']) }}>
    @foreach ($getCards() as $card)
        <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 shadow-sm dark:border-white/10 dark:bg-white/5">
            {{-- Empty $mobileAttributes: the entry's attribute bag is already rendered
                 on this view's root and must not be re-applied to every inner stack. --}}
            @include('filament-mobile-table::mobile-lines', [
                'mobileLines' => $card['lines'],
                'mobileAlignEnd' => false,
                'mobileContainerClass' => '',
                'mobileAttributes' => new \Illuminate\View\ComponentAttributeBag,
            ])

            @if (filled($card['links']))
                <div class="flex flex-wrap gap-x-4 gap-y-2 border-t border-gray-200 pt-3 dark:border-white/10">
                    @foreach ($card['links'] as $link)
                        <a href="{{ $link['url'] }}" target="{{ $link['target'] ?? '_blank' }}"
                           class="inline-flex items-center gap-1 text-sm font-medium text-primary-600 transition hover:text-primary-500 dark:text-primary-400 dark:hover:text-primary-300">
                            <x-filament::icon :icon="$link['icon'] ?? 'heroicon-o-paper-clip'" class="h-4 w-4" />
                            {{ $link['label'] }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    @endforeach
</div>
