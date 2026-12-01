<?php

declare(strict_types=1);

namespace Pharaonic\RSS\Tests\Unit\Elements;

use Pharaonic\RSS\Elements\Category;
use Pharaonic\RSS\Exceptions\InvalidElementException;
use Pharaonic\RSS\Item;

test('make stores the value', function (): void {
    $category = Category::make('PHP');

    $this->assertSame('PHP', $category->getValue());
    $this->assertNull($category->getDomain());
});

test('domain is optional', function (): void {
    $category = Category::make('PHP')->domain('https://example.com/categories');

    $this->assertSame('https://example.com/categories', $category->getDomain());
    $this->assertNull($category->domain('')->getDomain());
    $this->assertNull($category->domain(null)->getDomain());
});

test('zero is a valid value', function (): void {
    $this->assertSame('0', Category::make('0')->getValue());
});

/**
 * @return array<string, array{string}>
 */
function emptyValueProvider(): array
{
    return ['empty' => [''], 'blank' => ['  ']];
}

test('rejects empty values', function (string $value): void {
    $this->expectException(InvalidElementException::class);
    $this->expectExceptionMessage('The category value must not be empty.');

    Category::make($value);
})->with(emptyValueProvider());

test('serialization', function (): void {
    $xpath = $this->feedXpath($this->minimalFeed()->addItem(
        Item::make()
            ->title('Post')
            ->category(Category::make('Web & PHP')->domain('https://example.com/tags?a=1&b=2'))
            ->category('Plain'),
    ));

    $this->assertXPathValue('Web & PHP', $xpath, '//item/category[1]');
    $this->assertXPathValue('https://example.com/tags?a=1&b=2', $xpath, '//item/category[1]/@domain');
    $this->assertXPathValue('Plain', $xpath, '//item/category[2]');
    $this->assertXPathMissing($xpath, '//item/category[2]/@domain');
});
