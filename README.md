# Filament Mobile Table

Mobile card layouts for **Filament v5 tables and infolists**. Keep your real, sortable table on desktop — and collapse each row into a curated two-column card on mobile. Includes a matching stacked card list for infolists (the mobile counterpart of a `RepeatableEntry`).

| Desktop | Mobile |
|---|---|
| Regular Filament columns (sortable, searchable) | Two stacked "line" columns forming a card per row |

## Installation

```bash
composer require nhamtphat/filament-mobile-table
```

### Required: Tailwind setup

The package views are styled with Tailwind utilities that are **not** in Filament's precompiled stylesheet, so you need a [custom theme](https://filamentphp.com/docs/5.x/styling/overview#creating-a-custom-theme). Add the vendor views to your theme's CSS sources:

```css
/* resources/css/filament/admin/theme.css */
@import '../../../../vendor/filament/filament/resources/css/theme.css';

@source '../../../../app';
@source '../../../../resources/views';
@source '../../../../vendor/nhamtphat/filament-mobile-table/resources/views';
```

Then rebuild your theme (`npm run build`). If you skip this step the components render as unstyled text.

> The breakpoint classes used in the recipes below (`md:hidden`, `hidden md:block`) also come from your theme, not from this package — they're covered by the same custom theme requirement.

## Usage

### Tables: `MobileStackColumn`

Keep your desktop columns and mark them `->visibleFrom('md')`. Then pair **two** stack columns hidden from `md` up — the second one aligned to the end — to form the mobile card:

```php
use Nhamtphat\FilamentMobileTable\Tables\Columns\MobileStackColumn;

MobileStackColumn::make('mobile_info')
    ->label('Customer')
    ->lines([
        fn (Booking $record): array => ['text' => $record->customer_name, 'style' => 'title'],
        fn (Booking $record): ?string => $record->customer_phone,
        fn (Booking $record): array => [
            'text' => $record->roomType?->name,
            'style' => 'accent',
            'icon' => $record->is_confirmed ? Heroicon::CheckCircle : null,
        ],
        fn (Booking $record): ?array => $record->note
            ? ['text' => $record->note, 'style' => 'danger']
            : null, // blank lines are dropped — return null instead of wrapping in @if
    ])
    ->hiddenFrom('md'),

MobileStackColumn::make('mobile_status')
    ->label('Status')
    ->lines([
        fn (Booking $record): array => ['text' => $record->checkin_at->format('d/m/Y'), 'style' => 'title'],
        fn (Booking $record): string => $record->checkin_at->format('H:i').' - '.$record->checkout_at->format('H:i'),
        fn (Booking $record): array => ['badge' => $record->status_label, 'color' => $record->status_color],
    ])
    ->alignEnd()
    ->hiddenFrom('md'),
```

`->lines()` also accepts a single Closure returning the whole list. The `md` breakpoint is your choice — the components don't own a breakpoint; use any `->hiddenFrom()` / `->visibleFrom()` pair. Only `->alignEnd()` changes the layout (Start/Center behave like the default). Cell padding defaults to Filament's (`px-3 py-4`) and can be changed with `->containerClass()`.

### Infolists: `MobileCardListEntry`

Hide it on desktop with `md:hidden` and give the desktop `RepeatableEntry` (or table) `hidden md:block`:

```php
use Nhamtphat\FilamentMobileTable\Infolists\Components\MobileCardListEntry;

MobileCardListEntry::make('items')
    ->hiddenLabel()
    ->cards(fn (PurchaseOrder $record): array => $record->items->map(fn ($item): array => [
        'lines' => [
            ['text' => $item->name, 'style' => 'title', 'right' => ['badge' => $item->category, 'color' => 'info']],
            ['text' => $item->note],
            ['text' => $item->quantity.' × '.$item->unit_price, 'right' => ['text' => $item->subtotal, 'style' => 'success']],
        ],
        'links' => [
            ['label' => 'Attachment', 'url' => $item->attachment_url], // blank urls are dropped
        ],
    ])->all())
    ->extraAttributes(['class' => 'md:hidden']),
```

## Line schema

A line is a **string** (rendered muted), a **Closure** receiving the record, or an array:

| Key | Type | Meaning |
|---|---|---|
| `text` | `string\|Htmlable` | The line's text (`Htmlable` renders unescaped) |
| `style` | `string` | `title`, `muted` (default), `accent`, `danger`, `caption`, `success` |
| `icon` | `string\|Heroicon` | Icon after the text — blade-icons name or Filament's `Heroicon` enum |
| `iconClass` | `string` | Extra classes on the icon (e.g. `text-indigo-500`) |
| `class` | `string` | Extra classes on the line wrapper (e.g. `mt-2`) |
| `right` | `array\|string` | A second line rendered right-aligned on the same row |

Badge variant: `['badge' => 'Completed', 'color' => 'success']` — when both `badge` and `text` are set, the badge wins.

Blank lines (and blank `right` sides) are dropped automatically, so conditional content should return `null` or blank text rather than being wrapped in conditionals.

Card links (`MobileCardListEntry` only): `['label' => string, 'url' => ?string, 'icon' => ?string|Heroicon, 'target' => ?string]` — blank urls are dropped, `icon` defaults to a paper clip, `target` defaults to `_blank`.

A link can open one of the page's actions (a modal) instead of a url: `['label' => 'Chứng từ', 'action' => 'viewProof', 'arguments' => ['payment' => $payment->id]]` calls `mountAction('viewProof', [...])` on the page, so define `viewProofAction()` there. Links with neither a url nor an action are dropped.

`->compact()` trims the card padding and the gap between cards, for narrow columns.

## View internals (for contributors / view publishers)

Views are publishable with `php artisan vendor:publish --tag=filament-mobile-table-views`, though Filament discourages view overrides. If you touch the views, three constraints are load-bearing:

1. **Filament injects every public component method into custom views as Blade variables** (`$lines`, `$getLines`, …) — view locals use a `$mobile*` prefix and must never share a public method name.
2. **`$getExtraAttributeBag()` must render on each view's root element**, or `->extraAttributes()` silently disappears.
3. **`fi-ta-text` / `fi-ta-text-item` are Filament-internal classes deliberately reused**: their `overflow: hidden` lets table columns shrink and clip long text instead of forcing horizontal scroll on mobile. Re-check the mobile layout visually after Filament minor upgrades.

## Testing

```bash
composer test
```

## License

MIT — see [LICENSE.md](LICENSE.md).
