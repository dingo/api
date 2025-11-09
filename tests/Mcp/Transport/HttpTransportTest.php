<?php

namespace Dingo\Api\Tests\Mcp\Transport;

use Dingo\Api\Mcp\Transport\HttpTransport;
use Dingo\Api\Tests\BaseTestCase;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;

class HttpTransportTest extends BaseTestCase
{
    public function testTransportCanBeInstantiated()
    {
        $transport = new HttpTransport('test', 'https://example.com');

        $this->assertInstanceOf(HttpTransport::class, $transport);
        $this->assertEquals('test', $transport->getName());
        $this->assertEquals('https://example.com', $transport->getUrl());
    }

    public function testTransportIsNotConnectedByDefault()
    {
        $transport = new HttpTransport('test', 'https://example.com');

        $this->assertFalse($transport->isConnected());
    }

    public function testConnectSetsConnectedState()
    {
        // Create a mock handler with a successful response
        $mock = new MockHandler([
            new Response(200, [], '{"status":"ok"}'),
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new Client(['handler' => $handlerStack]);

        $transport = new HttpTransport('test', 'https://example.com');

        // Use reflection to inject the mocked client
        $reflection = new \ReflectionClass($transport);
        $property = $reflection->getProperty('client');
        $property->setAccessible(true);
        $property->setValue($transport, $client);

        $result = $transport->connect();

        $this->assertTrue($result);
        $this->assertTrue($transport->isConnected());
    }

    public function testConnectThrowsExceptionOnFailure()
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessageMatches('/Failed to connect to MCP server/');

        // Create a mock handler with a failed response
        $mock = new MockHandler([
            new RequestException('Connection failed', new Request('GET', 'test')),
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new Client(['handler' => $handlerStack]);

        $transport = new HttpTransport('test', 'https://example.com');

        // Use reflection to inject the mocked client
        $reflection = new \ReflectionClass($transport);
        $property = $reflection->getProperty('client');
        $property->setAccessible(true);
        $property->setValue($transport, $client);

        $transport->connect();
    }

    public function testSendReturnsResult()
    {
        // Create a mock handler with responses
        $mock = new MockHandler([
            new Response(200, [], '{"status":"ok"}'), // For connect
            new Response(200, [], '{"jsonrpc":"2.0","result":{"data":"test"},"id":"123"}'), // For send
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new Client(['handler' => $handlerStack]);

        $transport = new HttpTransport('test', 'https://example.com');

        // Use reflection to inject the mocked client
        $reflection = new \ReflectionClass($transport);
        $property = $reflection->getProperty('client');
        $property->setAccessible(true);
        $property->setValue($transport, $client);

        $result = $transport->send('testMethod', ['param' => 'value']);

        $this->assertEquals(['data' => 'test'], $result);
    }

    public function testSendThrowsExceptionOnError()
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessageMatches('/MCP server error/');

        // Create a mock handler with responses
        $mock = new MockHandler([
            new Response(200, [], '{"status":"ok"}'), // For connect
            new Response(200, [], '{"jsonrpc":"2.0","error":{"code":-32600,"message":"Invalid Request"},"id":"123"}'), // For send
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new Client(['handler' => $handlerStack]);

        $transport = new HttpTransport('test', 'https://example.com');

        // Use reflection to inject the mocked client
        $reflection = new \ReflectionClass($transport);
        $property = $reflection->getProperty('client');
        $property->setAccessible(true);
        $property->setValue($transport, $client);

        $transport->send('testMethod', ['param' => 'value']);
    }

    public function testDisconnectSetsConnectedToFalse()
    {
        $transport = new HttpTransport('test', 'https://example.com');

        // Use reflection to set connected to true
        $reflection = new \ReflectionClass($transport);
        $property = $reflection->getProperty('connected');
        $property->setAccessible(true);
        $property->setValue($transport, true);

        $this->assertTrue($transport->isConnected());

        $transport->disconnect();

        $this->assertFalse($transport->isConnected());
    }

    public function testTransportAcceptsCustomOptions()
    {
        $options = [
            'timeout' => 60,
            'verify' => false,
            'headers' => [
                'Authorization' => 'Bearer test-token',
            ],
        ];

        $transport = new HttpTransport('test', 'https://example.com', $options);

        $this->assertInstanceOf(HttpTransport::class, $transport);
    }
}
