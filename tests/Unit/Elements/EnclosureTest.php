<?php

declare(strict_types=1);

namespace Pharaonic\RSS\Tests\Unit\Elements;

use Pharaonic\RSS\Elements\Enclosure;
use Pharaonic\RSS\Exceptions\InvalidElementException;
use Pharaonic\RSS\Item;

test('make stores all values', function (): void {
    $enclosure = Enclosure::make('https://example.com/audio.mp3', 123456, 'audio/mpeg');

    $this->assertSame('https://example.com/audio.mp3', $enclosure->getUrl());
    $this->assertSame(123456, $enclosure->getLength());
    $this->assertSame('audio/mpeg', $enclosure->getType());
});

test('zero length is allowed for unknown sizes', function (): void {
    $this->assertSame(0, Enclosure::make('https://example.com/live.mp3', 0, 'audio/mpeg')->getLength());
});

test('rejects negative length', function (): void {
    $this->expectException(InvalidElementException::class);
    $this->expectExceptionMessage('The enclosure length must be zero or a positive number of bytes, -1 given.');

    Enclosure::make('https://example.com/audio.mp3', -1, 'audio/mpeg');
});

test('rejects empty url', function (): void {
    $this->expectException(InvalidElementException::class);
    $this->expectExceptionMessage('The enclosure url must not be empty.');

    Enclosure::make('', 1, 'audio/mpeg');
});

test('rejects empty type', function (): void {
    $this->expectException(InvalidElementException::class);
    $this->expectExceptionMessage('The enclosure type must not be empty.');

    Enclosure::make('https://example.com/audio.mp3', 1, ' ');
});

test('serialization', function (): void {
    $xpath = $this->feedXpath($this->minimalFeed()->addItem(
        Item::make()
            ->title('Episode')
            ->enclosure(Enclosure::make('https://example.com/audio.mp3?a=1&b=2', 123456, 'audio/mpeg')),
    ));

    $this->assertXPathCount(1, $xpath, '//item/enclosure');
    $this->assertXPathValue('https://example.com/audio.mp3?a=1&b=2', $xpath, '//item/enclosure/@url');
    $this->assertXPathValue('123456', $xpath, '//item/enclosure/@length');
    $this->assertXPathValue('audio/mpeg', $xpath, '//item/enclosure/@type');
    $this->assertXPathValue('', $xpath, '//item/enclosure');
});
