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
 *   'target' => ?string], ...]; target defaults to '_blank'. A link can open one of
 *   the page's actions (a modal) instead: ['label' => ..., 'action' => 'viewProof',
 *   'arguments' => ['payment' => 7]]. Null links and links with neither a url nor an action are dropped.
 *
 * ->compact() trims the card padding, for narrow columns.
 */
class MobileCardListEntry extends Entry
{
    protected string $view = 'filament-mobile-table::mobile-card-list';

    /** @var array<int, array<string, mixed>>|Closure */
    protected array|Closure $cards = [];

    protected bool|Closure $isCompact = false;

    /**
     * @param  array<int, array<string, mixed>>|Closure  $cards
     */
    public function cards(array|Closure $cards): static
    {
        $this->cards = $cards;

        return $this;
    }

    public function compact(bool|Closure $condition = true): static
    {
        $this->isCompact = $condition;

        return $this;
    }

    public function isCompact(): bool
    {
        return (bool) $this->evaluate($this->isCompact);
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
                    ->filter(fn (?array $link): bool => filled($link['url'] ?? null) || filled($link['action'] ?? null))
                    ->values()
                    ->all(),
            ])
            ->values()
            ->all();
    }
}
