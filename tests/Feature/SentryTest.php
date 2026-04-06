<?php

namespace Quill\Sentry\Tests\Feature;

use Quill\Sentry\Tests\TestCase;
use Quill\Sentry\Sentry;
use Quill\Http\HttpResponse;

class SentryTest extends TestCase
{
    /**
     * Verify that the middleware passes through a normal request correctly.
     */
    public function test_standard_request_passes_through(): void
    {
        $middleware = Sentry::new(['dsn' => 'https://abc@sentry.io/123']);
        $request = $this->createRequest('GET', '/api/ping');
        
        $response = $middleware->handle($request, $this->getNextHandler(200, ['status' => 'pong']));
        
        $this->assertEquals(200, $response->status);
        $this->assertEquals('pong', $response->data['status']);
    }

    /**
     * Verify that the middleware rethrows exceptions after (presumably) capturing them.
     */
    public function test_exception_is_rethrown(): void
    {
        $middleware = Sentry::new(['dsn' => 'https://abc@sentry.io/123']);
        $request = $this->createRequest();
        
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage("Critical Error");
        
        $middleware->handle($request, function() {
            throw new \RuntimeException("Critical Error");
        });
    }
}
