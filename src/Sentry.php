<?php

declare(strict_types=1);

namespace Quill\Sentry;

use Quill\Contracts\ConfigurableMiddleware;
use Quill\Contracts\MiddlewareInterface;
use Quill\Http\Request;
use Sentry\SentrySdk;
use function Sentry\init;
use function Sentry\captureException;

/**
 * Sentry integration for Quill.
 * Catch-and-report middleware for API errors.
 */
class Sentry implements MiddlewareInterface
{
    use ConfigurableMiddleware;

    /** @var array<string, mixed> */
    protected array $config = [];



    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $this->config = array_merge(self::defaults(), $config);
        
        if (isset($this->config['dsn'])) {
            init($this->config);
        }
    }

    /**
     * @return array<string, mixed>
     */
    protected static function defaults(): array
    {
        return [
            'dsn' => null,
            'environment' => 'production',
            'release' => '1.0.0',
            'sample_rate' => 1.0,
            'traces_sample_rate' => null, // Distributed tracing enabled if set
        ];
    }

    public function handle(Request $request, callable $next): mixed
    {
        try {
            return $next($request);
        } catch (\Throwable $e) {
            if ($this->config['dsn']) {
                captureException($e);
            }
            throw $e; // Forward to App's default exception handler
        }
    }
}
