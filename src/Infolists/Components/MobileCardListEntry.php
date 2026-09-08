<?php

namespace Nhamtphat\FilamentMobileTable\Infolists\Components;

use Closure;
use Filament\Infolists\Components\Entry;
use Nhamtphat\FilamentMobileTable\Support\MobileLines;

/**
 * Stacked card list for mobile infolist layouts — the mobile counterpart of a
 * desktop RepeatableEntry. Pair with ->extraAttributes(['class' => 'md:hidden']).
 *
 * Each card is ['lines' => [...], 'links' => [...]]:
 * - 'lines' uses the MobileLines schema (use a line's 'right' key for the
 *   badge/subtotal column of the card).
 * - 'links' is [['label' => string, 'url' => ?string, 'icon' => ?string|Heroicon,
 *   'target' => ?string], ...]; links with a blank url are dropped, target
 *   defaults to '_blank'.
 */
class MobileCardListEntry extends Entry
{
    protected string $view = 'filament-mobile-table::mobile-card-list';

    /** @var array<int, array<string, mixed>>|Closure */
    protected array|Closure $cards = [];

    /**
     * @param  array<int, array<string, mixed>>|Closure  $cards
     */
    public function cards(array|Closure $cards): static
    {
        $this->cards = $cards;

        return $this;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getCards(): array
    {
        // isset() on Filament's uninitialized typed $container: false (not an
        // error) on a schema-less entry, so getCards() works standalone too.
        $record = isset($this->container) ? $this->getRecord() : null;

        return collect($this->evaluate($this->cards))
            ->map(fn (array $card): array => [
                'lines' => MobileLines::normalize($card['lines'] ?? [], $record),
                'links' => collect($card['links'] ?? [])
                    ->filter(fn (array $link): bool => filled($link['url'] ?? null))
                    ->values()
                    ->all(),
            ])
            ->values()
            ->all();
    }
}
