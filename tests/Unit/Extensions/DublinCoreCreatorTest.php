<?php

declare(strict_types=1);

namespace Pharaonic\RSS\Tests\Unit\Extensions;

use Pharaonic\RSS\Exceptions\InvalidElementException;
use Pharaonic\RSS\Extensions\DublinCore\Creator;
use Pharaonic\RSS\Extensions\DublinCore\DublinCoreExtension;

test('declares the dublin core namespace', function (): void {
    $creator = Creator::make('Moamen Eltouny');

    $this->assertInstanceOf(DublinCoreExtension::class, $creator);
    $this->assertSame('dc', $creator->prefix());
    $this->assertSame('http://purl.org/dc/elements/1.1/', $creator->namespaceUri());
    $this->assertSame('Moamen Eltouny', $creator->getName());
});

test('writes the creator name', function (): void {
    $xml = $this->renderExtension(Creator::make('Tom & Jerry'));

    $this->assertStringContainsString('<dc:creator>Tom &amp; Jerry</dc:creator>', $xml);
    $this->assertXPathValue('Tom & Jerry', $this->xpath($xml), '/root/dc:creator');
});

test('writes arabic names', function (): void {
    $this->assertXPathValue('مؤمن الطوني', $this->extensionXpath(Creator::make('مؤمن الطوني')), '/root/dc:creator');
});

test('rejects empty name', function (): void {
    $this->expectException(InvalidElementException::class);
    $this->expectExceptionMessage('The dc:creator name must not be empty.');

    Creator::make('');
});
