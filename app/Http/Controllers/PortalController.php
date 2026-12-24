<?php
namespace App\Http\Controllers;
use App\Http\Controllers\Concerns\RendersViews;
use App\Models\ClientProject;
use App\Models\PortalMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class PortalController extends Controller
{
    use RendersViews;
    public function login()
    {
        if (Auth::check() && (Auth::user()->isClient() || Auth::user()->isAdmin())) {
            return redirect()->route('portal.dashboard');
        }
        return $this->renderView('portal.login');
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
        if (!(Auth::user()->isClient() || Auth::user()->isAdmin())) {
            Auth::logout();
            return back()->withErrors(['email' => 'This account does not have client portal access.']);
        }
        $request->session()->regenerate();
        return redirect()->intended(route('portal.dashboard'));
    }
    public function dashboard(Request $request)
    {
        $user = $request->user();
        $projects = ClientProject::with(['milestones', 'files', 'messages.user'])
            ->when(!$user->isAdmin(), fn ($q) => $q->where('user_id', $user->id))
            ->latest()->get();
        return $this->renderView('portal.dashboard', ['user' => $user, 'projects' => $projects]);
    }
    public function message(Request $request)
    {
        $data = $request->validate([
            'client_project_id' => ['required', 'integer', 'exists:client_projects,id'],
            'body' => ['required', 'string', 'max:3000'],
        ]);
        $project = ClientProject::findOrFail($data['client_project_id']);
        abort_unless($request->user()->isAdmin() || $project->user_id === $request->user()->id, 403);
        PortalMessage::create([
            'client_project_id' => $project->id,
            'user_id' => $request->user()->id,
            'body' => $data['body'],
        ]);
        return back()->with('success', 'Message sent.');
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('portal.login');
    }
}
