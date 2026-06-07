<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * A class defines the authenticated administrator users middleware
 */
class AuthenticateAdministrator
{
    /**
     * Handle an incoming request.
     *
     *
     * @return JsonResponse|mixed
     */
    public function handle(Request $request, Closure $next): mixed
    {
//        if (auth()->check() && $request->user()->user_type == ProfileTypes::ADMIN->value) {
//        }

        return $next($request);


//        return response()->json([
//            'error' => true,
//            'message' => __('Unauthorized Access'),
//        ], Response::HTTP_UNAUTHORIZED);

    }
}
