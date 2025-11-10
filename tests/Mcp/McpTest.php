<?php

namespace Dingo\Api\Tests\Mcp;

use Dingo\Api\Contract\Mcp\Transport;
use Dingo\Api\Mcp\Mcp;
use Dingo\Api\Tests\BaseTestCase;
use Illuminate\Container\Container;
use Mockery as m;

class McpTest extends BaseTestCase
{
    /**
     * @var Container
     */
    protected $container;

    /**
     * @var Mcp
     */
    protected $mcp;

    public function setUp(): void
    {
        parent::setUp();

        $this->container = new Container;
        $this->mcp = new Mcp($this->container, []);
    }

    public function testCanAddAndRetrieveTransport()
    {
        $transport = m::mock(Transport::class);

        $this->mcp->addTransport('test', $transport);

        $this->assertTrue($this->mcp->hasTransport('test'));
        $this->assertSame($transport, $this->mcp->transport('test'));
    }

    public function testCanRemoveTransport()
    {
        $transport = m::mock(Transport::class);

        $this->mcp->addTransport('test', $transport);
        $this->assertTrue($this->mcp->hasTransport('test'));

        $this->mcp->removeTransport('test');
        $this->assertFalse($this->mcp->hasTransport('test'));
    }

    public function testExceptionThrownWhenTransportNotFound()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('MCP transport [nonexistent] is not registered.');

        $this->mcp->transport('nonexistent');
    }

    public function testCanGetAllTransports()
    {
        $transport1 = m::mock(Transport::class);
        $transport2 = m::mock(Transport::class);

        $this->mcp->addTransport('test1', $transport1);
        $this->mcp->addTransport('test2', $transport2);

        $transports = $this->mcp->getTransports();

        $this->assertCount(2, $transports);
        $this->assertArrayHasKey('test1', $transports);
        $this->assertArrayHasKey('test2', $transports);
    }

    public function testExtendWithCallable()
    {
        $transport = m::mock(Transport::class);

        $this->mcp->extend('test', function ($container) use ($transport) {
            return $transport;
        });

        $this->assertTrue($this->mcp->hasTransport('test'));
        $this->assertSame($transport, $this->mcp->transport('test'));
    }

    public function testExtendWithObject()
    {
        $transport = m::mock(Transport::class);

        $this->mcp->extend('test', $transport);

        $this->assertTrue($this->mcp->hasTransport('test'));
        $this->assertSame($transport, $this->mcp->transport('test'));
    }
}
