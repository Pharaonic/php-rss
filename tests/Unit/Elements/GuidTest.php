<?php

declare(strict_types=1);

namespace Pharaonic\RSS\Tests\Unit\Elements;

use Pharaonic\RSS\Elements\Guid;
use Pharaonic\RSS\Exceptions\InvalidElementException;
use Pharaonic\RSS\Item;

test('is a permalink by default as in rss', function (): void {
    $guid = Guid::make('https://example.com/posts/1');

    $this->assertSame('https://example.com/posts/1', $guid->getValue());
    $this->assertTrue($guid->isPermaLink());
});

test('permalink can be disabled', function (): void {
    $guid = Guid::make('article-123')->permalink(false);

    $this->assertFalse($guid->isPermaLink());
    $this->assertTrue($guid->permalink()->isPermaLink());
});

test('value is not reinterpreted', function (): void {
    $this->assertSame(' Article 123 ', Guid::make(' Article 123 ')->getValue());
});

test('rejects empty values', function (): void {
    $this->expectException(InvalidElementException::class);
    $this->expectExceptionMessage('The guid value must not be empty.');

    Guid::make(' ');
});

test('permalink guid omits the default attribute', function (): void {
    $xpath = $this->feedXpath($this->minimalFeed()->addItem(
        Item::make()->title('Post')->guid(Guid::make('https://example.com/posts/1')),
    ));

    $this->assertXPathValue('https://example.com/posts/1', $xpath, '//item/guid');
    $this->assertXPathMissing($xpath, '//item/guid/@isPermaLink');
});

test('non permalink guid writes the attribute', function (): void {
    $xpath = $this->feedXpath($this->minimalFeed()->addItem(
        Item::make()->title('Post')->guid(Guid::make('article-123')->permalink(false)),
    ));

    $this->assertXPathValue('article-123', $xpath, '//item/guid');
    $this->assertXPathValue('false', $xpath, '//item/guid/@isPermaLink');
});
