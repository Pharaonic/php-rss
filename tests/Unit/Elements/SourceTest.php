<?php

declare(strict_types=1);

namespace Pharaonic\RSS\Tests\Unit\Elements;

use Pharaonic\RSS\Elements\Source;
use Pharaonic\RSS\Exceptions\InvalidElementException;
use Pharaonic\RSS\Item;

test('make stores title and url', function (): void {
    $source = Source::make('PHP News', 'https://example.com/rss.xml');

    $this->assertSame('PHP News', $source->getTitle());
    $this->assertSame('https://example.com/rss.xml', $source->getUrl());
});

test('rejects empty url', function (): void {
    $this->expectException(InvalidElementException::class);
    $this->expectExceptionMessage('The source url must not be empty.');

    Source::make('PHP News', '');
});

test('rejects empty title', function (): void {
    $this->expectException(InvalidElementException::class);
    $this->expectExceptionMessage('The source title must not be empty.');

    Source::make(' ', 'https://example.com/rss.xml');
});

test('serialization', function (): void {
    $xpath = $this->feedXpath($this->minimalFeed()->addItem(
        Item::make()->title('Post')->source(Source::make('PHP & News', 'https://example.com/rss.xml')),
    ));

    $this->assertXPathValue('PHP & News', $xpath, '//item/source');
    $this->assertXPathValue('https://example.com/rss.xml', $xpath, '//item/source/@url');
});
