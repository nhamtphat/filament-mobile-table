<?php

namespace Nhamtphat\FilamentMobileTable\Support;

use Closure;

/**
 * Shared line vocabulary for mobile layouts, rendered by the
 * `filament-mobile-table::mobile-lines` view. Used by MobileStackColumn
 * (tables) and MobileCardListEntry (infolists).
 *
 * A line is a string (rendered muted), a Closure receiving the record, or:
 * [
 *     'text' => string|Htmlable, 'style' => 'title'|'muted'|'accent'|'danger'|'caption'|'success',
 *     'icon' => ?string|Heroicon, 'iconClass' => ?string,
 *     'class' => ?string,        // extra classes on the line wrapper (e.g. 'mt-2')
 *     'right' => ?array|string,  // a second line rendered right-aligned on the same row
 * ]
 * or ['badge' => string, 'color' => string]. Blank lines are dropped, so
 * conditional lines can return null instead of wrapping markup in @if.
 */
final class MobileLines
{
    /**
     * @internal Consumers author the line schema; only the package's components call normalize().
     *
     * @param  array<int, array<string, mixed>|Closure|string|null>  $lines
     * @return array<int, array<string, mixed>>
     */
    public static function normalize(array $lines, mixed $record = null): array
    {
        return collect($lines)
            ->map(fn ($line) => $line instanceof Closure ? $line($record) : $line)
            ->map(function ($line): ?array {
                if (is_string($line)) {
                    return ['text' => $line];
                }

                if (! is_array($line)) {
                    return null;
                }

                if (is_string($line['right'] ?? null)) {
                    $line['right'] = ['text' => $line['right']];
                }

                if (isset($line['right']) && ! self::hasContent($line['right'])) {
                    unset($line['right']);
                }

                return $line;
            })
            ->filter(fn (?array $line): bool => $line !== null && (self::hasContent($line) || isset($line['right'])))
            ->values()
            ->all();
    }

    /**
     * @param  array<string, mixed>  $side
     */
    private static function hasContent(array $side): bool
    {
        return filled($side['text'] ?? null) || filled($side['badge'] ?? null);
    }
}
