<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Tymon\JWTAuth\Facades\JWTAuth;

/**
 * Initializes tenancy for protected API routes from the authenticated user.
 *
 * Runs after jwt.auth. The tenant always comes from the authenticated user's
 * record, never from request input. If the user has no tenant, the tenant no
 * longer exists, or the token was issued for another tenant, the request is
 * rejected instead of running without tenant scoping.
 */
class InitializeTenancyFromJWT {
    public function handle(Request $request, Closure $next): Response {
        $tenantId = JWTAuth::user()?->tenant_id;

        if (! $tenantId) {
            return $this->deny();
        }

        $claimedTenantId = JWTAuth::getPayload()->get('tenant_id');

        if ($claimedTenantId !== null && $claimedTenantId !== $tenantId) {
            return $this->deny();
        }

        $tenant = Tenant::find($tenantId);

        if (! $tenant) {
            return $this->deny();
        }

        tenancy()->initialize($tenant);

        return $next($request);
    }

    private function deny(): Response {
        return response()->json([
            'message' => 'This account is not linked to an active tenant.',
        ], Response::HTTP_FORBIDDEN);
    }
}
