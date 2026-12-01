<?php

declare(strict_types=1);

namespace Pharaonic\RSS\Tests\Unit;

use Pharaonic\RSS\Exceptions\InvalidElementException;
use Pharaonic\RSS\Exceptions\InvalidFeedException;
use Pharaonic\RSS\Exceptions\InvalidItemException;
use Pharaonic\RSS\Exceptions\RssException;
use RuntimeException;

test('hierarchy', function (): void {
    $this->assertInstanceOf(RuntimeException::class, new RssException());
    $this->assertInstanceOf(RssException::class, InvalidFeedException::missingTitle());
    $this->assertInstanceOf(RssException::class, InvalidItemException::missingTitleOrDescription());
    $this->assertInstanceOf(RssException::class, InvalidElementException::emptyValue('guid', 'value'));
});

test('named constructors return their own type', function (): void {
    $this->assertInstanceOf(InvalidFeedException::class, InvalidFeedException::missingLink());
    $this->assertInstanceOf(InvalidFeedException::class, InvalidFeedException::missingDescription());
    $this->assertInstanceOf(InvalidItemException::class, InvalidItemException::ambiguousGuidPermalink());
    $this->assertInstanceOf(InvalidElementException::class, InvalidElementException::invalidEnclosureLength(-1));
    $this->assertInstanceOf(
        InvalidElementException::class,
        InvalidElementException::invalidNamespace('xml', 'urn:x', 'the prefix is reserved by XML'),
    );
});

test('messages', function (): void {
    $this->assertSame(
        'An RSS item requires at least a title or a description.',
        InvalidItemException::missingTitleOrDescription()->getMessage(),
    );
    $this->assertSame(
        'The RSS item at position 3 requires at least a title or a description.',
        InvalidItemException::missingTitleOrDescription(3)->getMessage(),
    );
    $this->assertSame(
        'Invalid XML namespace "xml" => "urn:x": the prefix is reserved by XML.',
        InvalidElementException::invalidNamespace('xml', 'urn:x', 'the prefix is reserved by XML')->getMessage(),
    );
});
