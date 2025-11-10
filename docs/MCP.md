# Model Context Protocol (MCP) Transport

The Dingo API framework now supports MCP (Model Context Protocol) transports, allowing seamless integration with MCP-compatible servers.

## Table of Contents

- [Overview](#overview)
- [Installation](#installation)
- [Configuration](#configuration)
- [Usage](#usage)
- [Testing](#testing)
- [API Reference](#api-reference)
- [Examples](#examples)

## Overview

The MCP transport layer provides a flexible and extensible way to communicate with MCP servers using various protocols. Currently, HTTP/HTTPS transport is supported with JSON-RPC 2.0.

### Features

- ✅ HTTP/HTTPS transport support
- ✅ JSON-RPC 2.0 protocol
- ✅ Authentication header support
- ✅ Configurable timeouts and SSL verification
- ✅ Laravel service container integration
- ✅ Facade support for convenient access
- ✅ Extensible architecture for custom transports

## Installation

The MCP transport functionality is included in the Dingo API package. No additional installation is required.

### Requirements

- PHP >= 7.2
- GuzzleHttp >= 6.0
- Laravel/Lumen >= 5.8

## Configuration

### 1. Environment Variables

Add your MCP API key to your `.env` file:

```env
KLAVIS_STRATA_API_KEY=your-api-key-here
```

### 2. Configuration File

MCP transports are configured in `config/api.php`:

```php
'mcp' => [
    'transports' => [
        'klavis-strata' => [
            'type' => 'http',
            'url' => 'https://strata.klavis.ai/mcp/?strata_id=3befb976-1fc9-4ff0-9e87-a173b12657c6',
            'options' => [
                'timeout' => 30,
                'verify' => true,
                'headers' => [
                    'Authorization' => 'Bearer ' . env('KLAVIS_STRATA_API_KEY'),
                ],
            ],
        ],
    ],
],
```

### 3. Service Provider

The `McpServiceProvider` is automatically registered in the Dingo API framework. No manual registration is needed.

## Usage

### Using the Facade

The easiest way to use MCP transports is through the MCP facade:

```php
use Dingo\Api\Facade\MCP;

// Get a transport instance
$transport = MCP::transport('klavis-strata');

// Connect to the MCP server
$transport->connect();

// Send a request
$result = $transport->send('methodName', [
    'param1' => 'value1',
    'param2' => 'value2',
]);

// Disconnect when done
$transport->disconnect();
```

### Using Dependency Injection

```php
use Dingo\Api\Mcp\Mcp;

class MyController
{
    protected $mcp;

    public function __construct(Mcp $mcp)
    {
        $this->mcp = $mcp;
    }

    public function index()
    {
        $transport = $this->mcp->transport('klavis-strata');
        $result = $transport->send('tools/list', []);

        return response()->json($result);
    }
}
```

### Manual Instantiation

```php
use Dingo\Api\Mcp\Transport\HttpTransport;

$transport = new HttpTransport(
    'my-server',
    'https://mcp-server.example.com/mcp',
    [
        'timeout' => 60,
        'verify' => true,
        'headers' => [
            'Authorization' => 'Bearer your-token',
            'X-Custom-Header' => 'value',
        ],
    ]
);

$transport->connect();
$result = $transport->send('methodName', ['param' => 'value']);
$transport->disconnect();
```

## Testing

### Running Tests

Run the MCP test suite:

```bash
vendor/bin/phpunit tests/Mcp
```

Run all tests:

```bash
vendor/bin/phpunit
```

### Test Coverage

The MCP implementation includes comprehensive tests:

- `tests/Mcp/McpTest.php` - Tests for the MCP manager
- `tests/Mcp/Transport/HttpTransportTest.php` - Tests for HTTP transport

## API Reference

### Transport Interface

```php
interface Transport
{
    public function connect();
    public function send($method, array $params = []);
    public function disconnect();
    public function isConnected();
}
```

### MCP Manager

```php
class Mcp
{
    public function transport($name);
    public function getTransports();
    public function addTransport($name, $transport);
    public function hasTransport($name);
    public function removeTransport($name);
    public function extend($key, $transport);
}
```

### HTTP Transport

```php
class HttpTransport implements Transport
{
    public function __construct($name, $url, array $options = []);
    public function connect();
    public function send($method, array $params = []);
    public function disconnect();
    public function isConnected();
    public function getName();
    public function getUrl();
}
```

## Examples

### Example 1: List Available Tools

```php
$transport = MCP::transport('klavis-strata');
$transport->connect();

$tools = $transport->send('tools/list', []);

foreach ($tools as $tool) {
    echo "Tool: {$tool['name']}\n";
    echo "Description: {$tool['description']}\n";
}

$transport->disconnect();
```

### Example 2: Call a Tool

```php
$transport = MCP::transport('klavis-strata');
$transport->connect();

$result = $transport->send('tools/call', [
    'name' => 'calculator',
    'arguments' => [
        'operation' => 'add',
        'a' => 5,
        'b' => 3,
    ],
]);

echo "Result: {$result}\n";

$transport->disconnect();
```

### Example 3: Error Handling

```php
use Dingo\Api\Facade\MCP;

try {
    $transport = MCP::transport('klavis-strata');
    $transport->connect();

    $result = $transport->send('invalidMethod', []);

} catch (\RuntimeException $e) {
    // Handle connection or server errors
    echo "Error: " . $e->getMessage();
} catch (\InvalidArgumentException $e) {
    // Handle invalid transport name
    echo "Transport not found: " . $e->getMessage();
} finally {
    if (isset($transport) && $transport->isConnected()) {
        $transport->disconnect();
    }
}
```

### Example 4: Adding Custom Transports

```php
use Dingo\Api\Facade\MCP;
use Dingo\Api\Mcp\Transport\HttpTransport;

// Extend with a custom transport at runtime
MCP::extend('custom-server', function ($container) {
    return new HttpTransport(
        'custom-server',
        'https://custom-mcp-server.example.com/mcp',
        [
            'timeout' => 60,
            'headers' => [
                'X-API-Key' => env('CUSTOM_SERVER_API_KEY'),
            ],
        ]
    );
});

// Use the custom transport
$transport = MCP::transport('custom-server');
```

## Advanced Topics

### Custom Transport Implementation

You can create custom transport types by implementing the `Transport` interface:

```php
namespace App\Mcp\Transport;

use Dingo\Api\Contract\Mcp\Transport;

class CustomTransport implements Transport
{
    public function connect()
    {
        // Your connection logic
    }

    public function send($method, array $params = [])
    {
        // Your request logic
    }

    public function disconnect()
    {
        // Your disconnection logic
    }

    public function isConnected()
    {
        // Your connection check logic
    }
}
```

### Security Considerations

1. **Always use HTTPS** in production environments
2. **Store API keys** in environment variables, never in code
3. **Enable SSL verification** (`verify => true`) unless testing locally
4. **Use timeouts** to prevent hanging requests
5. **Validate responses** before processing data

### Troubleshooting

#### Connection Errors

```php
// Enable Guzzle debug mode
$transport = new HttpTransport('test', $url, [
    'debug' => true, // Shows detailed connection information
]);
```

#### SSL Certificate Issues

```php
// For local development only - disable SSL verification
$transport = new HttpTransport('test', $url, [
    'verify' => false, // WARNING: Only for local development!
]);
```

#### Timeout Issues

```php
// Increase timeout for slow servers
$transport = new HttpTransport('test', $url, [
    'timeout' => 120, // 2 minutes
]);
```

## Contributing

Contributions are welcome! Please ensure:

1. All tests pass: `vendor/bin/phpunit`
2. Code follows PSR-2 standards
3. New features include tests
4. Documentation is updated

## License

The Dingo API framework is open-sourced software licensed under the [MIT license](LICENSE).
