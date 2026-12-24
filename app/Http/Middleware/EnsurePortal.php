<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
/** Portal: logged-in client or admin. */
class EnsurePortal
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if (!$user) return redirect()->route('portal.login');
        if (!($user->isClient() || $user->isAdmin())) abort(403, 'You do not have access to the client portal.');
        return $next($request);
    }
}
