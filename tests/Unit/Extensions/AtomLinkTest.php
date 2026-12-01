<?php

declare(strict_types=1);

namespace Pharaonic\RSS\Tests\Unit\Extensions;

use Pharaonic\RSS\Exceptions\InvalidElementException;
use Pharaonic\RSS\Extensions\Atom\AtomExtension;
use Pharaonic\RSS\Extensions\Atom\Link;

test('declares the atom namespace', function (): void {
    $link = Link::make('https://example.com/rss.xml');

    $this->assertInstanceOf(AtomExtension::class, $link);
    $this->assertSame('atom', $link->prefix());
    $this->assertSame('http://www.w3.org/2005/Atom', $link->namespaceUri());
});

test('writes only the href by default', function (): void {
    $xpath = $this->extensionXpath(Link::make('https://example.com/rss.xml'));

    $this->assertXPathValue('https://example.com/rss.xml', $xpath, '/root/atom:link/@href');
    $this->assertXPathCount(1, $xpath, '/root/atom:link/@*');
});

test('self link shortcut', function (): void {
    $xpath = $this->extensionXpath(Link::self('https://example.com/rss.xml'));

    $this->assertXPathValue('https://example.com/rss.xml', $xpath, '/root/atom:link/@href');
    $this->assertXPathValue('self', $xpath, '/root/atom:link/@rel');
    $this->assertXPathValue('application/rss+xml', $xpath, '/root/atom:link/@type');
});

test('writes all attributes in order', function (): void {
    $xml = $this->renderExtension(
        Link::make('https://example.com/feed?a=1&b=2')
            ->rel('alternate')
            ->type('text/html')
            ->hreflang('ar')
            ->title('النسخة العربية')
            ->length(1024),
    );

    $this->assertStringContainsString(
        '<atom:link href="https://example.com/feed?a=1&amp;b=2" rel="alternate" type="text/html" '
        . 'hreflang="ar" title="النسخة العربية" length="1024"/>',
        $xml,
    );
    $this->parse($xml);
});

test('optional attributes can be removed', function (): void {
    $xpath = $this->extensionXpath(
        Link::self('https://example.com/rss.xml')->rel(null)->type('')->length(null),
    );

    $this->assertXPathCount(1, $xpath, '/root/atom:link/@*');
});

test('getters return null by default', function (): void {
    $link = Link::make('https://example.com/rss.xml');

    $this->assertSame('https://example.com/rss.xml', $link->getHref());
    $this->assertNull($link->getRel());
    $this->assertNull($link->getType());
    $this->assertNull($link->getHreflang());
    $this->assertNull($link->getTitle());
    $this->assertNull($link->getLength());
});

test('getters return the configured values', function (): void {
    $link = Link::make('https://example.com/feed')
        ->rel('alternate')
        ->type('text/html')
        ->hreflang('ar')
        ->title('النسخة العربية')
        ->length(1024);

    $this->assertSame('alternate', $link->getRel());
    $this->assertSame('text/html', $link->getType());
    $this->assertSame('ar', $link->getHreflang());
    $this->assertSame('النسخة العربية', $link->getTitle());
    $this->assertSame(1024, $link->getLength());
});

test('self link getters', function (): void {
    $link = Link::self('https://example.com/rss.xml');

    $this->assertSame('self', $link->getRel());
    $this->assertSame('application/rss+xml', $link->getType());
});

test('removed attributes are returned as null', function (): void {
    $link = Link::self('https://example.com/rss.xml')->rel(null)->type('');

    $this->assertNull($link->getRel());
    $this->assertNull($link->getType());
});

test('rejects empty href', function (): void {
    $this->expectException(InvalidElementException::class);
    $this->expectExceptionMessage('The atom:link href must not be empty.');

    Link::make('');
});

test('rejects negative length', function (): void {
    $this->expectException(InvalidElementException::class);
    $this->expectExceptionMessage('The atom:link length must be at least 0, -1 given.');

    Link::make('https://example.com/rss.xml')->length(-1);
});
