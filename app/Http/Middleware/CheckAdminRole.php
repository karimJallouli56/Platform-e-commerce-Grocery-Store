<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
class CheckAdminRole
{
    /**
     * Handle an incoming request.
     */
    public function handle($request, Closure $next)
    {
        $user = auth()->user();



        if (!$user || $user->role !== 'admin') {
            abort(403, 'Access denied. Admins only.');
        }

        return $next($request);
    }
}
