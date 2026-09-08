<?php

namespace Nhamtphat\FilamentMobileTable\Tables\Columns;

use Closure;
use Filament\Tables\Columns\Column;
use Nhamtphat\FilamentMobileTable\Support\MobileLines;

/**
 * Card-style stacked column for mobile table layouts.
 *
 * Pair two of these (one default, one ->alignEnd()) with ->hiddenFrom('md')
 * to get a two-column mobile card while keeping the regular table on desktop.
 * Only Alignment::End is honored; Start/Center render like the default.
 *
 * See MobileLines for the line schema.
 */
class MobileStackColumn extends Column
{
    protected string $view = 'filament-mobile-table::mobile-lines';

    /** @var array<int, array<string, mixed>|Closure|string|null>|Closure */
    protected array|Closure $lines = [];

    protected string|Closure $containerClass = 'px-3 py-4';

    /**
     * @param  array<int, array<string, mixed>|Closure|string|null>|Closure  $lines
     */
    public function lines(array|Closure $lines): static
    {
        $this->lines = $lines;

        return $this;
    }

    /**
     * Classes on the stack's root element (default mimics Filament cell padding).
     */
    public function containerClass(string|Closure $class): static
    {
        $this->containerClass = $class;

        return $this;
    }

    public function getContainerClass(): string
    {
        return (string) $this->evaluate($this->containerClass);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getLines(): array
    {
        return MobileLines::normalize($this->evaluate($this->lines), $this->getRecord());
    }
}
