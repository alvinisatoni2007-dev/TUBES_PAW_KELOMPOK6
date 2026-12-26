<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

/** Login API memakai Basic Auth (email + password) tanpa session. */
class ApiBasicAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        try {
            Auth::onceBasic();
        } catch (UnauthorizedHttpException) {
            return response()->json(['message' => 'Email atau password salah.'], 401, ['WWW-Authenticate' => 'Basic']);
        }

        return $next($request);
    }
}
