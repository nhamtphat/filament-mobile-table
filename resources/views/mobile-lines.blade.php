{{-- Renders a stack of lines (see Nhamtphat\FilamentMobileTable\Support\MobileLines for the schema).
     Used directly as the MobileStackColumn view, and @included by mobile-card-list with
     explicit $mobileLines / $mobileAlignEnd / $mobileContainerClass / $mobileAttributes. --}}
@php
    $styles = [
        'title' => 'text-sm font-semibold leading-6 text-gray-950 dark:text-white',
        'muted' => 'text-sm font-medium text-gray-500 dark:text-gray-400',
        'accent' => 'text-sm font-semibold text-primary-600 dark:text-primary-400',
        'danger' => 'text-sm font-bold text-danger-600 dark:text-danger-400',
        'caption' => 'text-xs text-gray-500 dark:text-gray-400',
        'success' => 'text-sm font-bold text-success-600 dark:text-success-400',
    ];

    // Filament injects every public component method as a Blade variable
    // ($lines, $getLines, ...), so locals here must not share a public method name.
    $mobileLines ??= $getLines();
    $mobileAlignEnd ??= $getAlignment() === \Filament\Support\Enums\Alignment::End;
    $mobileContainerClass ??= $getContainerClass();
    $mobileAttributes ??= $getExtraAttributeBag();
    // In a card (mobile-card-list) the card pads itself: fi-ta-text would add a table cell's padding on top.
    $mobileInCard ??= false;
@endphp

<div {{ $mobileAttributes->class(['grid gap-y-1.5', 'fi-ta-text' => ! $mobileInCard, $mobileContainerClass, 'justify-items-end' => $mobileAlignEnd]) }}>
    @foreach ($mobileLines as $line)
        @if (isset($line['right']))
            <div class="flex w-full items-start justify-between gap-3 {{ $line['class'] ?? '' }}">
                @foreach ([$line, $line['right']] as $side)
                    {{-- fi-ta-text-item: Filament sets overflow-hidden, letting table columns shrink instead of forcing min-content width --}}
                    <div class="fi-ta-text-item inline-flex min-w-0 items-center gap-1.5">
                        @if (filled($side['badge'] ?? null))
                            <x-filament::badge :color="$side['color'] ?? 'gray'" size="sm">
                                {{ $side['badge'] }}
                            </x-filament::badge>
                        @elseif (filled($side['text'] ?? null))
                            <span class="{{ $styles[$side['style'] ?? 'muted'] }}">{{ $side['text'] }}</span>
                        @endif
                        @if (filled($side['icon'] ?? null))
                            <x-filament::icon :icon="$side['icon']" :class="'h-4 w-4 shrink-0 '.($side['iconClass'] ?? '')" />
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div class="fi-ta-text-item inline-flex items-center gap-1.5 {{ $line['class'] ?? '' }}">
                @if (filled($line['badge'] ?? null))
                    <x-filament::badge :color="$line['color'] ?? 'gray'" size="sm">
                        {{ $line['badge'] }}
                    </x-filament::badge>
                @elseif (filled($line['text'] ?? null))
                    <span class="{{ $styles[$line['style'] ?? 'muted'] }}">{{ $line['text'] }}</span>
                @endif
                @if (filled($line['icon'] ?? null))
                    <x-filament::icon :icon="$line['icon']" :class="'h-4 w-4 shrink-0 '.($line['iconClass'] ?? '')" />
                @endif
            </div>
        @endif
    @endforeach
</div>
