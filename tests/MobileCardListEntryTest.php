<?php

namespace Nhamtphat\FilamentMobileTable\Tests;

use Nhamtphat\FilamentMobileTable\Infolists\Components\MobileCardListEntry;

class MobileCardListEntryTest extends TestCase
{
    public function test_blank_link_urls_and_blank_right_sides_are_dropped(): void
    {
        $entry = MobileCardListEntry::make('items')->cards([
            [
                'lines' => [
                    ['text' => 'Item', 'style' => 'title', 'right' => ['badge' => 'Cat', 'color' => 'gray']],
                    ['right' => ['text' => null, 'style' => 'caption']],
                ],
                'links' => [
                    ['label' => 'Kept', 'url' => 'https://example.com/file.pdf'],
                    ['label' => 'Dropped', 'url' => null],
                ],
            ],
        ]);

        $card = $entry->getCards()[0];

        $this->assertSame(
            [['label' => 'Kept', 'url' => 'https://example.com/file.pdf']],
            $card['links'],
        );
        $this->assertCount(1, $card['lines'], 'line with a blank right side is dropped');
    }

    public function test_get_cards_works_without_a_schema_container(): void
    {
        $entry = MobileCardListEntry::make('items')->cards(fn (): array => [
            ['lines' => ['hello'], 'links' => []],
        ]);

        $this->assertSame([['lines' => [['text' => 'hello']], 'links' => []]], $entry->getCards());
    }

    public function test_a_link_can_open_an_action_instead_of_a_url(): void
    {
        $entry = MobileCardListEntry::make('items')->compact()->cards([
            ['lines' => ['x'], 'links' => [
                ['label' => 'Proof', 'action' => 'viewProof', 'arguments' => ['payment' => 7]],
                ['label' => 'Dropped'],
                null,
            ]],
        ]);

        $this->assertSame([['label' => 'Proof', 'action' => 'viewProof', 'arguments' => ['payment' => 7]]], $entry->getCards()[0]['links']);
        $this->assertTrue($entry->isCompact());
        $this->assertFalse(MobileCardListEntry::make('items')->isCompact());
    }

    public function test_lines_in_a_card_carry_no_table_cell_padding(): void
    {
        $render = fn (array $extra): string => view('filament-mobile-table::mobile-lines', [
            'mobileLines' => [['text' => 'x']],
            'mobileAlignEnd' => false,
            'mobileContainerClass' => '',
            'mobileAttributes' => new \Illuminate\View\ComponentAttributeBag,
            ...$extra,
        ])->render();

        $this->assertStringContainsString('gap-y-1.5 fi-ta-text"', $render([]));
        $this->assertStringNotContainsString('fi-ta-text"', $render(['mobileInCard' => true]));
    }
}
