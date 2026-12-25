<?php

namespace App\Services;

/**
 * The plain-text format the admin blog editor uses, turned into the article blocks the blog
 * page renders (and back again, so a saved article opens in the editor as it was written).
 *
 *   ## Heading               a section heading (h2)
 *   ### Sub-heading          a smaller heading (h3)
 *   Plain text               a paragraph; blank lines separate paragraphs
 *   - item                   a bullet list (one item per line)
 *   1. item                  numbered steps (one per line)
 *   > text                   a small note
 *   !> Title | text          a highlighted warning box
 *   | Head | Head |          a table: the first row is the header, a |---| row is optional
 *   [offers]                 a "See current deals" button
 *
 * **bold** works inside paragraphs, lists, steps and notes.
 */
class BlogMarkup
{
    /**
     * @return list<array<string, mixed>>
     */
    public static function toBlocks(string $text): array
    {
        $lines = preg_split('/\R/', str_replace("\t", '    ', $text)) ?: [];
        $blocks = [];
        $paragraph = [];

        $flushParagraph = function () use (&$paragraph, &$blocks): void {
            if ($paragraph !== []) {
                $blocks[] = ['type' => 'p', 'text' => implode(' ', $paragraph)];
                $paragraph = [];
            }
        };

        $count = count($lines);

        for ($i = 0; $i < $count; $i++) {
            $line = trim($lines[$i]);

            if ($line === '') {
                $flushParagraph();

                continue;
            }

            if (preg_match('/^(#{2,3})\s+(.+)$/', $line, $match)) {
                $flushParagraph();
                $blocks[] = ['type' => strlen($match[1]) === 2 ? 'h2' : 'h3', 'text' => trim($match[2])];

                continue;
            }

            if (strcasecmp($line, '[offers]') === 0) {
                $flushParagraph();
                $blocks[] = ['type' => 'offers'];

                continue;
            }

            if (preg_match('/^!>\s*(.+)$/', $line, $match)) {
                $flushParagraph();
                [$title, $body] = array_pad(array_map('trim', explode('|', $match[1], 2)), 2, '');
                $blocks[] = $body === ''
                    ? ['type' => 'callout', 'title' => 'Good to know', 'text' => $title]
                    : ['type' => 'callout', 'title' => $title, 'text' => $body];

                continue;
            }

            if (preg_match('/^>\s*(.+)$/', $line, $match)) {
                $flushParagraph();
                $blocks[] = ['type' => 'note', 'text' => trim($match[1])];

                continue;
            }

            if (preg_match('/^[-*•]\s+/', $line)) {
                $flushParagraph();
                $items = [];
                while ($i < $count && preg_match('/^[-*•]\s+(.+)$/', trim($lines[$i]), $match)) {
                    $items[] = trim($match[1]);
                    $i++;
                }
                $i--;
                $blocks[] = ['type' => 'list', 'bullet' => true, 'items' => $items];

                continue;
            }

            if (preg_match('/^\d+[.)]\s+/', $line)) {
                $flushParagraph();
                $items = [];
                while ($i < $count && preg_match('/^\d+[.)]\s+(.+)$/', trim($lines[$i]), $match)) {
                    $items[] = trim($match[1]);
                    $i++;
                }
                $i--;
                $blocks[] = ['type' => 'steps', 'items' => $items];

                continue;
            }

            if (str_starts_with($line, '|')) {
                $flushParagraph();
                $rows = [];
                while ($i < $count && str_starts_with(trim($lines[$i]), '|')) {
                    $row = trim($lines[$i]);
                    $i++;
                    if (preg_match('/^\|[\s:|-]+\|?$/', $row)) {
                        continue; // the optional |---|---| separator
                    }
                    $rows[] = array_map('trim', explode('|', trim($row, '|')));
                }
                $i--;
                if ($rows !== []) {
                    $head = array_shift($rows);
                    $width = count($head);
                    $rows = array_map(fn (array $row): array => array_slice(array_pad($row, $width, ''), 0, $width), $rows);
                    $blocks[] = ['type' => 'table', 'head' => $head, 'rows' => $rows];
                }

                continue;
            }

            $paragraph[] = $line;
        }

        $flushParagraph();

        return $blocks;
    }

    /**
     * @param  array<int, array<string, mixed>>  $blocks
     */
    public static function fromBlocks(array $blocks): string
    {
        $parts = [];

        foreach ($blocks as $block) {
            $parts[] = match ($block['type'] ?? '') {
                'h2' => '## '.$block['text'],
                'h3' => '### '.$block['text'],
                'p' => $block['text'],
                'note' => '> '.$block['text'],
                'callout' => '!> '.$block['title'].' | '.$block['text'],
                'offers' => '[offers]',
                'list' => implode("\n", array_map(fn (string $item): string => '- '.$item, $block['items'] ?? [])),
                'steps' => implode("\n", array_map(
                    fn (string $item, int $index): string => ($index + 1).'. '.$item,
                    $block['items'] ?? [],
                    array_keys($block['items'] ?? []),
                )),
                'table' => self::table($block['head'] ?? [], $block['rows'] ?? []),
                default => null,
            };
        }

        return implode("\n\n", array_filter($parts, fn (?string $part): bool => $part !== null && $part !== ''));
    }

    /**
     * @param  array<int, array{value?: string, label?: string}>  $stats
     */
    public static function statsToText(array $stats): string
    {
        return implode("\n", array_map(fn (array $stat): string => ($stat['value'] ?? '').' | '.($stat['label'] ?? ''), $stats));
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    public static function statsFromText(?string $text): array
    {
        $stats = [];

        foreach (preg_split('/\R/', (string) $text) ?: [] as $line) {
            [$value, $label] = array_pad(array_map('trim', explode('|', $line, 2)), 2, '');
            if ($value !== '') {
                $stats[] = ['value' => $value, 'label' => $label];
            }
        }

        return $stats;
    }

    /**
     * @param  array<int, string>  $head
     * @param  array<int, array<int, string>>  $rows
     */
    private static function table(array $head, array $rows): string
    {
        $line = fn (array $cells): string => '| '.implode(' | ', $cells).' |';

        return implode("\n", [
            $line($head),
            $line(array_fill(0, max(1, count($head)), '---')),
            ...array_map($line, $rows),
        ]);
    }
}
