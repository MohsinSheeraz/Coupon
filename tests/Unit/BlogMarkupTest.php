<?php

namespace Tests\Unit;

use App\Services\BlogMarkup;
use PHPUnit\Framework\TestCase;

class BlogMarkupTest extends TestCase
{
    public function test_every_block_type_is_parsed(): void
    {
        $text = <<<'TEXT'
        ## Heading
        ### Question?
        A paragraph
        on two lines.

        - one
        - two

        1. first
        2. second

        > A note.

        !> Risk warning | Prices change.

        | Topic | What it says |
        |---|---|
        | Shipping | Free |

        [offers]
        TEXT;

        $this->assertSame([
            ['type' => 'h2', 'text' => 'Heading'],
            ['type' => 'h3', 'text' => 'Question?'],
            ['type' => 'p', 'text' => 'A paragraph on two lines.'],
            ['type' => 'list', 'bullet' => true, 'items' => ['one', 'two']],
            ['type' => 'steps', 'items' => ['first', 'second']],
            ['type' => 'note', 'text' => 'A note.'],
            ['type' => 'callout', 'title' => 'Risk warning', 'text' => 'Prices change.'],
            ['type' => 'table', 'head' => ['Topic', 'What it says'], 'rows' => [['Shipping', 'Free']]],
            ['type' => 'offers'],
        ], BlogMarkup::toBlocks($text));
    }

    public function test_blocks_survive_a_round_trip(): void
    {
        $blocks = [
            ['type' => 'h2', 'text' => 'About'],
            ['type' => 'p', 'text' => 'Some **bold** text.'],
            ['type' => 'steps', 'items' => ['a', 'b']],
            ['type' => 'table', 'head' => ['Gift', 'Inside', 'Price'], 'rows' => [['Box', '8', '$40']]],
            ['type' => 'list', 'bullet' => true, 'items' => ['x']],
            ['type' => 'callout', 'title' => 'Warning', 'text' => 'Careful.'],
            ['type' => 'note', 'text' => 'Note.'],
        ];

        $this->assertSame($blocks, BlogMarkup::toBlocks(BlogMarkup::fromBlocks($blocks)));
    }

    public function test_stats_lines_are_parsed(): void
    {
        $this->assertSame(
            [['value' => 'Free', 'label' => 'shipping'], ['value' => '30 days', 'label' => '']],
            BlogMarkup::statsFromText("Free | shipping\n\n30 days"),
        );
    }
}
