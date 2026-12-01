<?php

declare(strict_types=1);

namespace Pharaonic\RSS\Tests\Unit\Elements;

use Pharaonic\RSS\Elements\Cloud;
use Pharaonic\RSS\Elements\CloudProtocol;
use Pharaonic\RSS\Exceptions\InvalidElementException;

test('make stores all values', function (): void {
    $cloud = Cloud::make('rpc.example.com', 80, '/RPC2', 'myCloud.rssPleaseNotify', CloudProtocol::XML_RPC);

    $this->assertSame('rpc.example.com', $cloud->getDomain());
    $this->assertSame(80, $cloud->getPort());
    $this->assertSame('/RPC2', $cloud->getPath());
    $this->assertSame('myCloud.rssPleaseNotify', $cloud->getRegisterProcedure());
    $this->assertSame('xml-rpc', $cloud->getProtocol());
});

test('http post may have an empty register procedure', function (): void {
    $cloud = Cloud::make('rpc.example.com', 443, '/rsscloud/pleaseNotify', '', CloudProtocol::HTTP_POST);

    $this->assertSame('', $cloud->getRegisterProcedure());
});

/**
 * @return array<string, array{int}>
 */
function invalidPortProvider(): array
{
    return ['zero' => [0], 'negative' => [-80], 'too large' => [65536]];
}

test('rejects invalid ports', function (int $port): void {
    $this->expectException(InvalidElementException::class);
    $this->expectExceptionMessage(sprintf('The cloud port must be between 1 and 65535, %d given.', $port));

    Cloud::make('rpc.example.com', $port, '/RPC2', 'notify', CloudProtocol::SOAP);
})->with(invalidPortProvider());

test('rejects unknown protocols', function (): void {
    $this->expectException(InvalidElementException::class);
    $this->expectExceptionMessage('The cloud protocol must be one of [xml-rpc, soap, http-post], "rest" given.');

    Cloud::make('rpc.example.com', 80, '/RPC2', 'notify', 'rest');
});

test('rejects empty domain', function (): void {
    $this->expectException(InvalidElementException::class);
    $this->expectExceptionMessage('The cloud domain must not be empty.');

    Cloud::make('', 80, '/RPC2', 'notify', CloudProtocol::XML_RPC);
});

test('rejects empty path', function (): void {
    $this->expectException(InvalidElementException::class);
    $this->expectExceptionMessage('The cloud path must not be empty.');

    Cloud::make('rpc.example.com', 80, '', 'notify', CloudProtocol::XML_RPC);
});

test('serialization', function (): void {
    $xpath = $this->feedXpath($this->minimalFeed()->cloud(
        Cloud::make('rpc.example.com', 80, '/RPC2', 'myCloud.rssPleaseNotify', CloudProtocol::XML_RPC),
    ));

    $this->assertXPathValue('rpc.example.com', $xpath, '/rss/channel/cloud/@domain');
    $this->assertXPathValue('80', $xpath, '/rss/channel/cloud/@port');
    $this->assertXPathValue('/RPC2', $xpath, '/rss/channel/cloud/@path');
    $this->assertXPathValue('myCloud.rssPleaseNotify', $xpath, '/rss/channel/cloud/@registerProcedure');
    $this->assertXPathValue('xml-rpc', $xpath, '/rss/channel/cloud/@protocol');
});
