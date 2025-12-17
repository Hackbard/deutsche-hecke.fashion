<?php

namespace Webkult\ShirtIGoImporter\Http\Middleware;

use Saloon\Contracts\RequestMiddleware;
use Saloon\Http\PendingRequest;

class ShirtigoRateLimiter implements RequestMiddleware
{
    /**
     * Timestamp of the last request.
     *
     * @var float
     */
    protected static $lastRequestTime = 0;

    /**
     * Apply the middleware.
     *
     * @param  \Saloon\Http\PendingRequest  $pendingRequest
     * @return void
     */
    public function __invoke(PendingRequest $pendingRequest): void
    {
        $currentTime = microtime(true);
        $timeSinceLastRequest = $currentTime - self::$lastRequestTime;

        // Ensure at least 1 second between requests (60 requests per minute)
        if ($timeSinceLastRequest < 1.0) {
            $sleepTime = (1.0 - $timeSinceLastRequest) * 1000000;
            usleep((int) $sleepTime);
        }

        self::$lastRequestTime = microtime(true);
    }
}
