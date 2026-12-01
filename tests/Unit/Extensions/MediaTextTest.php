<?php

declare(strict_types=1);

namespace Pharaonic\RSS\Tests\Unit\Extensions;

use Pharaonic\RSS\Exceptions\InvalidElementException;
use Pharaonic\RSS\Extensions\Media\Description;
use Pharaonic\RSS\Extensions\Media\MediaExtension;
use Pharaonic\RSS\Extensions\Media\TextConstruct;
use Pharaonic\RSS\Extensions\Media\Title;

test('title declares the media namespace', function (): void {
    $title = Title::make('Launch video');

    $this->assertInstanceOf(MediaExtension::class, $title);
    $this->assertSame('media', $title->prefix());
    $this->assertSame('http://search.yahoo.com/mrss/', $title->namespaceUri());
    $this->assertSame('Launch video', $title->getText());
    $this->assertNull($title->getType());
});

test('make returns the concrete class', function (): void {
    $this->assertInstanceOf(Title::class, Title::make('A'));
    $this->assertInstanceOf(Description::class, Description::make('A'));
    $this->assertInstanceOf(Title::class, Title::make('A')->type(TextConstruct::TYPE_PLAIN));
});

test('writes title', function (): void {
    $xpath = $this->extensionXpath(Title::make('Launch & demo'));

    $this->assertXPathValue('Launch & demo', $xpath, '/root/media:title');
    $this->assertXPathMissing($xpath, '/root/media:title/@type');
});

test('writes html description', function (): void {
    $html = '<p>A <b>bold</b> demo</p>';
    $xpath = $this->extensionXpath(Description::make($html)->type(Description::TYPE_HTML));

    $this->assertXPathValue($html, $xpath, '/root/media:description');
    $this->assertXPathValue('html', $xpath, '/root/media:description/@type');
});

test('rejects unknown types', function (): void {
    $this->expectException(InvalidElementException::class);
    $this->expectExceptionMessage('The media:title type must be one of [plain, html], "markdown" given.');

    Title::make('A')->type('markdown');
});

test('rejects empty text', function (): void {
    $this->expectException(InvalidElementException::class);
    $this->expectExceptionMessage('The media:description text must not be empty.');

    Description::make('');
});
