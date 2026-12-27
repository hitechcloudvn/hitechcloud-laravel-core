<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Core\Http;

use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Verifies the signature of an incoming webhook before the route runs.
 *
 * Subclasses provide the secret and the SDK verifier. On success the decoded payload is stored in the request
 * attribute {@see self::ATTRIBUTE}; on failure the middleware answers 401 JSON without calling the route.
 */
abstract class WebhookMiddleware
{
    public const ATTRIBUTE = 'hitechcloud_webhook';

    /** Webhook signing secret, or null when it is not configured. */
    abstract protected function secret(): ?string;

    /**
     * Verify the raw payload and return the decoded event. Must throw when the signature is invalid.
     *
     * @param array<string, list<string|null>> $headers request headers (lower-case names)
     */
    abstract protected function verify(string $payload, array $headers, string $secret): mixed;

    public function handle(Request $request, Closure $next): Response
    {
        $secret = $this->secret();
        if ($secret === null || $secret === '') {
            return new JsonResponse(['ok' => false, 'error' => 'webhook_secret_not_configured'], 500);
        }
        try {
            $event = $this->verify((string) $request->getContent(), $request->headers->all(), $secret);
        } catch (\Throwable $error) {
            return new JsonResponse(['ok' => false, 'error' => 'invalid_signature', 'message' => $error->getMessage()], 401);
        }
        $request->attributes->set(self::ATTRIBUTE, $event);

        return $next($request);
    }

    /**
     * Flatten Symfony header bags (name => list of values) to name => first value.
     *
     * @param array<string, list<string|null>|string|null> $headers
     *
     * @return array<string, string>
     */
    public static function flattenHeaders(array $headers): array
    {
        $flat = [];
        foreach ($headers as $name => $values) {
            $value = \is_array($values) ? ($values[0] ?? null) : $values;
            if ($value !== null) {
                $flat[strtolower((string) $name)] = (string) $value;
            }
        }

        return $flat;
    }
}
