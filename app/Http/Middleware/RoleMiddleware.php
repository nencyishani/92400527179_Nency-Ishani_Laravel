<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        if (auth()->user()->role !== $role) {
            return redirect()->route(auth()->user()->isAdmin() ? 'admin.dashboard' : 'user.home')
                ->with('error', 'You are not allowed to open that panel.');
        }
        return $next($request);
    }
}
