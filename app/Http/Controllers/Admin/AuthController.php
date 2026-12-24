<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Concerns\RendersViews;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class AuthController extends Controller
{
    use RendersViews;
    public function login()
    {
        if (Auth::check() && (Auth::user()->isAdmin() || Auth::user()->isEditor())) {
            return redirect()->route('admin.dashboard');
        }
        return $this->renderView('admin.login');
    }
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);
        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'These credentials do not match our records.']);
        }
        if (!(Auth::user()->isAdmin() || Auth::user()->isEditor())) {
            Auth::logout();
            return back()->withErrors(['email' => 'This account does not have admin access.']);
        }
        $request->session()->regenerate();
        return redirect()->intended(route('admin.dashboard'));
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }
}
