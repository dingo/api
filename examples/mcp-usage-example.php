<?php

/**
 * MCP Transport Usage Example
 *
 * This script demonstrates how to use the MCP (Model Context Protocol) transport
 * functionality in the Dingo API framework.
 *
 * Prerequisites:
 * 1. Set up your .env file with the API key:
 *    KLAVIS_STRATA_API_KEY=your-api-key-here
 *
 * 2. Ensure your Laravel application is properly configured
 */

require __DIR__ . '/../vendor/autoload.php';

use Dingo\Api\Facade\MCP;
use Dingo\Api\Mcp\Mcp;
use Dingo\Api\Mcp\Transport\HttpTransport;
use Illuminate\Container\Container;

// Example 1: Using the Facade (recommended in Laravel applications)
echo "=== Example 1: Using MCP Facade ===\n";

// This assumes the MCP service provider is registered in your Laravel app
try {
    // Get the transport instance
    $transport = MCP::transport('klavis-strata');

    // Connect to the MCP server
    echo "Connecting to MCP server...\n";
    $transport->connect();

    // Send a request
    echo "Sending request...\n";
    $result = $transport->send('exampleMethod', [
        'parameter1' => 'value1',
        'parameter2' => 'value2',
    ]);

    echo "Response:\n";
    print_r($result);

    // Disconnect when done
    $transport->disconnect();
    echo "Disconnected.\n\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n\n";
}

// Example 2: Direct instantiation (for standalone usage)
echo "=== Example 2: Direct Instantiation ===\n";

$container = new Container();

// Create the HTTP transport manually
$httpTransport = new HttpTransport(
    'klavis-strata',
    'https://strata.klavis.ai/mcp/?strata_id=3befb976-1fc9-4ff0-9e87-a173b12657c6',
    [
        'timeout' => 30,
        'verify' => true,
        'headers' => [
            'Authorization' => 'Bearer ' . getenv('KLAVIS_STRATA_API_KEY'),
        ],
    ]
);

// Create MCP manager and register the transport
$mcp = new Mcp($container);
$mcp->addTransport('klavis-strata', $httpTransport);

try {
    // Get the transport
    $transport = $mcp->transport('klavis-strata');

    echo "Transport name: " . $transport->getName() . "\n";
    echo "Transport URL: " . $transport->getUrl() . "\n";
    echo "Connected: " . ($transport->isConnected() ? 'Yes' : 'No') . "\n";

    // Connect and use the transport
    echo "Connecting...\n";
    $transport->connect();
    echo "Connected: " . ($transport->isConnected() ? 'Yes' : 'No') . "\n";

    // Example: List available methods or tools
    // $result = $transport->send('tools/list', []);
    // print_r($result);

    $transport->disconnect();
    echo "Disconnected.\n\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n\n";
}

// Example 3: Extending with custom transports
echo "=== Example 3: Extending with Custom Transport ===\n";

$mcp = new Mcp($container);

// Add transport using extend method
$mcp->extend('custom-server', function ($container) {
    return new HttpTransport(
        'custom-server',
        'https://custom-mcp-server.example.com/mcp',
        [
            'timeout' => 60,
            'verify' => true,
            'headers' => [
                'X-Custom-Header' => 'custom-value',
            ],
        ]
    );
});

echo "Registered transports:\n";
foreach ($mcp->getTransports() as $name => $transport) {
    echo "  - {$name}: " . $transport->getUrl() . "\n";
}

// Example 4: Error handling
echo "\n=== Example 4: Error Handling ===\n";

$mcp = new Mcp($container);

try {
    // This will throw an exception because the transport doesn't exist
    $transport = $mcp->transport('nonexistent');
} catch (\InvalidArgumentException $e) {
    echo "Expected error: " . $e->getMessage() . "\n";
}

echo "\nAll examples completed!\n";
