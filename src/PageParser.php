<?php

declare(strict_types=1);

namespace App;

use Symfony\Component\DomCrawler\Crawler;

final class PageParser
{
    /**
     * @return array{h1: ?string, title: ?string, description: ?string}
     */
    public function parse(string $html): array
    {
        $crawler = new Crawler($html);

        return [
            'h1' => $this->text($crawler, 'h1'),
            'title' => $this->text($crawler, 'title'),
            'description' => $this->description($crawler),
        ];
    }

    private function text(Crawler $crawler, string $selector): ?string
    {
        $node = $crawler->filter($selector);

        if ($node->count() === 0) {
            return null;
        }

        $value = $node->text();

        return $value === '' ? null : $value;
    }

    private function description(Crawler $crawler): ?string
    {
        $node = $crawler->filter('meta[name="description"]');

        if ($node->count() === 0) {
            return null;
        }

        $content = $node->attr('content');

        if ($content === null || $content === '') {
            return null;
        }

        return $content;
    }
}
