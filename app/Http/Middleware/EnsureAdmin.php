<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
/** admin|editor pass; with parameter "full" only admin (users/settings/backup). */
class EnsureAdmin
{
    public function handle(Request $request, Closure $next, ?string $level = null)
    {
        $user = $request->user();
        if (!$user) return redirect()->route('admin.login');
        if ($level === 'full' ? !$user->isAdmin() : !($user->isAdmin() || $user->isEditor())) {
            abort(403, 'You do not have access to this area.');
        }
        return $next($request);
    }
}
