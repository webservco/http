<?php

declare(strict_types=1);

namespace Tests\Unit\WebServCo\Http\Service\Message\Request\Server;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ServerRequestInterface;
use WebServCo\Http\Service\Message\Request\Server\ServerHeadersAcceptService;

use function array_keys;
use function array_values;

/** The Accept service is supplied by webservco/http-request-service, outside this package's coverage. */
#[CoversNothing]
final class ServerHeadersAcceptProcessorTest extends TestCase
{
    private const string HTTP_ACCEPT = 'text/html,application/xhtml+xml,application/xml;q=0.9,'
        . 'image/avif,image/webp,*/*;q=0.8';

    public function testGetAcceptStringWorks(): void
    {
        $serverRequest = $this->createMock(ServerRequestInterface::class);
        $serverRequest->expects(self::once())->method('getHeader')->with('Accept')->willReturn([self::HTTP_ACCEPT]);

        $serverHeadersAcceptService = new ServerHeadersAcceptService();

        self::assertSame(self::HTTP_ACCEPT, $serverHeadersAcceptService->getAcceptHeaderValue($serverRequest));
    }

    public function testGetAcceptHeaderValueWorks(): void
    {
        $serverHeadersAcceptService = new ServerHeadersAcceptService();

        $items = $serverHeadersAcceptService->parseAcceptList(self::HTTP_ACCEPT);

        self::assertSame(['1.6', '1.5', '1.3', '1.2', '0.9.4', '0.8.1'], array_keys($items));
        self::assertSame(
            ['text/html', 'application/xhtml+xml', 'image/avif', 'image/webp', 'application/xml', '*/*'],
            array_values($items),
        );
    }
}
