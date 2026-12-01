<?php

declare(strict_types=1);

namespace Pharaonic\RSS\Tests\Unit\Elements;

use Pharaonic\RSS\Elements\CloudProtocol;
use Pharaonic\RSS\Elements\Day;

test('days follow the rss specification', function (): void {
    $this->assertSame(
        ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
        Day::all(),
    );

    $this->assertTrue(Day::isValid(Day::SUNDAY));
    $this->assertFalse(Day::isValid('sunday'));
    $this->assertFalse(Day::isValid('Sun'));
});

test('cloud protocols follow the rss specification', function (): void {
    $this->assertSame(['xml-rpc', 'soap', 'http-post'], CloudProtocol::all());

    $this->assertTrue(CloudProtocol::isValid(CloudProtocol::HTTP_POST));
    $this->assertFalse(CloudProtocol::isValid('XML-RPC'));
    $this->assertFalse(CloudProtocol::isValid('rest'));
});
