<?php

declare(strict_types=1);

namespace Pharaonic\RSS\Tests\Unit\Extensions;

use Pharaonic\RSS\Exceptions\InvalidElementException;
use Pharaonic\RSS\Extensions\Media\Content;
use Pharaonic\RSS\Extensions\Media\Description;
use Pharaonic\RSS\Extensions\Media\Thumbnail;
use Pharaonic\RSS\Extensions\Media\Title;

test('declares the media namespace', function (): void {
    $content = Content::make('https://example.com/video.mp4');

    $this->assertSame('media', $content->prefix());
    $this->assertSame('http://search.yahoo.com/mrss/', $content->namespaceUri());
});

test('writes only the url by default', function (): void {
    $xpath = $this->extensionXpath(Content::make('https://example.com/video.mp4'));

    $this->assertXPathValue('https://example.com/video.mp4', $xpath, '/root/media:content/@url');
    $this->assertXPathCount(1, $xpath, '/root/media:content/@*');
    $this->assertXPathCount(0, $xpath, '/root/media:content/*');
});

test('writes all attributes in order', function (): void {
    $xml = $this->renderExtension(
        Content::make('https://example.com/video.mp4')
            ->fileSize(12216320)
            ->type('video/mp4')
            ->medium(Content::MEDIUM_VIDEO)
            ->isDefault()
            ->expression(Content::EXPRESSION_FULL)
            ->bitrate(128)
            ->duration(185)
            ->width(1920)
            ->height(1080)
            ->lang('en'),
    );

    $this->assertStringContainsString(
        '<media:content url="https://example.com/video.mp4" fileSize="12216320" type="video/mp4" '
        . 'medium="video" isDefault="true" expression="full" bitrate="128" duration="185" '
        . 'width="1920" height="1080" lang="en"/>',
        $xml,
    );
});

test('is default can be false', function (): void {
    $xpath = $this->extensionXpath(Content::make('https://example.com/video.mp4')->isDefault(false));

    $this->assertXPathValue('false', $xpath, '/root/media:content/@isDefault');
});

test('writes nested elements', function (): void {
    $xpath = $this->extensionXpath(
        Content::make('https://example.com/video.mp4')
            ->type('video/mp4')
            ->title(Title::make('Launch video'))
            ->description(Description::make('Behind the scenes'))
            ->thumbnail(Thumbnail::make('https://example.com/1.jpg'))
            ->thumbnail(Thumbnail::make('https://example.com/2.jpg')),
    );

    $this->assertSame(
        ['media:title', 'media:description', 'media:thumbnail', 'media:thumbnail'],
        $this->childNames($xpath, '/root/media:content'),
    );
    $this->assertXPathValue('Launch video', $xpath, '/root/media:content/media:title');
    $this->assertXPathValue('Behind the scenes', $xpath, '/root/media:content/media:description');
    $this->assertSame(
        ['https://example.com/1.jpg', 'https://example.com/2.jpg'],
        $this->xpathValues($xpath, '/root/media:content/media:thumbnail/@url'),
    );
});

test('getters return null by default', function (): void {
    $content = Content::make('https://example.com/video.mp4');

    $this->assertSame('https://example.com/video.mp4', $content->getUrl());
    $this->assertNull($content->getFileSize());
    $this->assertNull($content->getType());
    $this->assertNull($content->getMedium());
    $this->assertNull($content->getIsDefault());
    $this->assertNull($content->getExpression());
    $this->assertNull($content->getBitrate());
    $this->assertNull($content->getDuration());
    $this->assertNull($content->getWidth());
    $this->assertNull($content->getHeight());
    $this->assertNull($content->getLang());
    $this->assertNull($content->getTitle());
    $this->assertNull($content->getDescription());
    $this->assertSame([], $content->getThumbnails());
});

test('getters return the configured values', function (): void {
    $title = Title::make('Launch video');
    $description = Description::make('Behind the scenes');
    $first = Thumbnail::make('https://example.com/1.jpg');
    $second = Thumbnail::make('https://example.com/2.jpg');

    $content = Content::make('https://example.com/video.mp4')
        ->fileSize(12216320)
        ->type('video/mp4')
        ->medium(Content::MEDIUM_VIDEO)
        ->isDefault(false)
        ->expression(Content::EXPRESSION_FULL)
        ->bitrate(128)
        ->duration(185)
        ->width(1920)
        ->height(1080)
        ->lang('en')
        ->title($title)
        ->description($description)
        ->thumbnail($first)
        ->thumbnail($second);

    $this->assertSame(12216320, $content->getFileSize());
    $this->assertSame('video/mp4', $content->getType());
    $this->assertSame('video', $content->getMedium());
    $this->assertFalse($content->getIsDefault());
    $this->assertSame('full', $content->getExpression());
    $this->assertSame(128, $content->getBitrate());
    $this->assertSame(185, $content->getDuration());
    $this->assertSame(1920, $content->getWidth());
    $this->assertSame(1080, $content->getHeight());
    $this->assertSame('en', $content->getLang());
    $this->assertSame($title, $content->getTitle());
    $this->assertSame($description, $content->getDescription());
    $this->assertSame([$first, $second], $content->getThumbnails());
});

test('rejects empty url', function (): void {
    $this->expectException(InvalidElementException::class);
    $this->expectExceptionMessage('The media:content url must not be empty.');

    Content::make('');
});

test('rejects unknown medium', function (): void {
    $this->expectException(InvalidElementException::class);
    $this->expectExceptionMessage(
        'The media:content medium must be one of [image, audio, video, document, executable], "movie" given.',
    );

    Content::make('https://example.com/video.mp4')->medium('movie');
});

test('rejects unknown expression', function (): void {
    $this->expectException(InvalidElementException::class);
    $this->expectExceptionMessage('The media:content expression must be one of [sample, full, nonstop]');

    Content::make('https://example.com/video.mp4')->expression('partial');
});

/**
 * @return array<string, array{string, int, string}>
 */
function invalidNumberProvider(): array
{
    return [
        'fileSize' => ['fileSize', -1, 'fileSize must be at least 0, -1'],
        'bitrate' => ['bitrate', -1, 'bitrate must be at least 0, -1'],
        'duration' => ['duration', -1, 'duration must be at least 0, -1'],
        'width' => ['width', 0, 'width must be at least 1, 0'],
        'height' => ['height', 0, 'height must be at least 1, 0'],
    ];
}

test('rejects invalid numbers', function (string $setter, int $value, string $message): void {
    $this->expectException(InvalidElementException::class);
    $this->expectExceptionMessage(sprintf('The media:content %s given.', $message));

    Content::make('https://example.com/video.mp4')->{$setter}($value);
})->with(invalidNumberProvider());

test('zero is allowed for sizes and durations', function (): void {
    $xpath = $this->extensionXpath(
        Content::make('https://example.com/live.mp3')->fileSize(0)->bitrate(0)->duration(0),
    );

    $this->assertXPathValue('0', $xpath, '/root/media:content/@fileSize');
    $this->assertXPathValue('0', $xpath, '/root/media:content/@bitrate');
    $this->assertXPathValue('0', $xpath, '/root/media:content/@duration');
});
