<?php

namespace Nhamtphat\FilamentMobileTable\Tests;

use Filament\Support\Icons\Heroicon;
use Nhamtphat\FilamentMobileTable\Tables\Columns\MobileStackColumn;

class MobileStackColumnTest extends TestCase
{
    public function test_lines_are_normalized_and_blank_lines_dropped(): void
    {
        $column = MobileStackColumn::make('test')->lines([
            'plain string',
            fn (): array => ['text' => 'from closure', 'style' => 'title'],
            fn (): ?array => null,
            ['text' => null, 'style' => 'danger'],
            ['text' => 'left', 'right' => 'string right'],
            ['text' => 'kept', 'right' => ['text' => null]],
            ['badge' => 'Done', 'color' => 'success'],
        ]);

        $this->assertSame([
            ['text' => 'plain string'],
            ['text' => 'from closure', 'style' => 'title'],
            ['text' => 'left', 'right' => ['text' => 'string right']],
            ['text' => 'kept'],
            ['badge' => 'Done', 'color' => 'success'],
        ], $column->getLines());
    }

    public function test_lines_accepts_a_whole_list_closure(): void
    {
        $column = MobileStackColumn::make('test')->lines(fn (): array => [
            ['text' => 'computed', 'style' => 'title'],
        ]);

        $this->assertSame([['text' => 'computed', 'style' => 'title']], $column->getLines());
    }

    public function test_column_view_renders_lines_html(): void
    {
        $html = MobileStackColumn::make('test')
            ->lines([
                ['text' => 'Hello line', 'style' => 'title'],
                ['badge' => 'Badge label', 'color' => 'success'],
            ])
            ->toHtml();

        $this->assertStringContainsString('Hello line', $html);
        $this->assertStringContainsString('Badge label', $html);
        $this->assertStringContainsString('fi-ta-text-item', $html, 'load-bearing Filament class must survive refactors');
    }

    public function test_extra_attributes_render_on_the_root_element(): void
    {
        $html = MobileStackColumn::make('test')
            ->lines([['text' => 'x']])
            ->extraAttributes(['data-marker' => 'yes'])
            ->toHtml();

        $this->assertStringContainsString('data-marker="yes"', $html);
    }

    public function test_container_class_is_configurable(): void
    {
        $html = MobileStackColumn::make('test')
            ->lines([['text' => 'x']])
            ->containerClass('p-0')
            ->toHtml();

        $this->assertStringContainsString('p-0', $html);
        $this->assertStringNotContainsString('px-3 py-4', $html);
    }

    public function test_icons_accept_the_heroicon_enum_and_strings(): void
    {
        $html = MobileStackColumn::make('test')
            ->lines([
                ['text' => 'enum', 'icon' => Heroicon::CheckCircle],
                ['text' => 'string', 'icon' => 'heroicon-s-moon'],
            ])
            ->toHtml();

        $this->assertSame(2, substr_count($html, '<svg'));
    }
}
