<?php

namespace Laravel\Ai\Gateway\Laravel\Concerns;

use Illuminate\Http\Client\RequestException;

trait HandlesLaravelErrors
{
    /**
     * Determine if the gateway rejected the request for a missing, invalid, or unusable API key.
     *
     * A 403 means the key's organization is disabled or its network is not allowed. A 429 "rate_limited" without a Retry-After header is the lockout after repeated failed authentication, while one with the header is an ordinary per-key rate limit.
     */
    protected function isInvalidApiKey(RequestException $exception): bool
    {
        $status = $exception->response?->status();

        return $status === 401
            || $status === 403
            || ($status === 429
                && $exception->response->json('error.code') === 'rate_limited'
                && $exception->response->header('Retry-After') === '');
    }

    /**
     * The status codes that indicate the gateway or its upstream is transiently unavailable.
     *
     * @return list<int>
     */
    protected function overloadedStatusCodes(): array
    {
        return [500, 502, 503, 504, 520, 522, 524, 529];
    }
}
