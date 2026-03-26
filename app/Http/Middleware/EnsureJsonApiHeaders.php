<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureJsonApiHeaders
{
    /**
     * The JSON:API spec (section 7.1) requires clients to send:
     *   Accept: application/vnd.api+json
     *
     * If they send a different Accept header (not the JSON:API media type
     * and not a wildcard), we return 406 Not Acceptable.
     *
     * We also force every response to have the correct Content-Type.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $accept = $request->header('Accept', '');

        // Allow: no Accept header, wildcard, or the correct JSON:API type
        $isAcceptable = empty($accept)
            || str_contains($accept, 'application/vnd.api+json')
            || str_contains($accept, '*/*');

        if (! $isAcceptable) {
            return response()->json([
                'errors' => [[
                    'status' => '406',
                    'title' => 'Not Acceptable',
                    'detail' => 'This API only serves application/vnd.api+json responses.',
                ]],
            ], 406, ['Content-Type' => 'application/vnd.api+json']);
        }

        $response = $next($request);

        // Stamp the correct Content-Type on every API response
        $response->headers->set('Content-Type', 'application/vnd.api+json');

        return $response;
    }
}
