<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;

class RoleMiddleware {
    // Use: ->middleware('role:admin,staff')
    public function handle(Request $request, Closure $next, string ...$roles) {
        if (!$request->user() || !in_array($request->user()->role, $roles)) {
            abort(403, 'Aap ko is page ki ijazat nahi hai.');
        }
        return $next($request);
    }
}
