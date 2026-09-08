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
}
