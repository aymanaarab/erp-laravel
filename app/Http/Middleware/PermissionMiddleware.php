<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PermissionMiddleware
{
    public function handle(Request $request, Closure $next, ...$permissions)
    {
        if (Auth::check()) {
            foreach ($permissions as $permission) {
                if (Auth::user()->hasPermissionTo($permission)) {
                    return $next($request);
                }
            }
        }
        
        if ($request->wantsJson()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        
        return redirect()->back()->with('error', 'You do not have permission to perform this action.');
    }
}
