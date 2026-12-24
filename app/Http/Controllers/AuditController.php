<?php
namespace App\Http\Controllers;
use App\Http\Controllers\Concerns\RendersViews;
use App\Models\Lead;
use App\Support\SiteAuditor;
use Illuminate\Http\Request;
class AuditController extends Controller
{
    use RendersViews;
    public function index()
    {
        return $this->renderView('audit', ['result' => session('audit_result')]);
    }
    public function store(Request $request, SiteAuditor $auditor)
    {
        $data = $request->validate([
            'url' => ['required', 'string', 'max:500'],
            'name' => ['nullable', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:160'],
            'website_url_hp' => ['prohibited'],
        ]);
        $url = trim($data['url']);
        if (!preg_match('#^https?://#i', $url)) $url = 'https://' . $url;
        $result = $auditor->audit($url);
        if (!$result['ok']) {
            return back()->withInput()->withErrors(['url' => $result['error']]);
        }
        Lead::create([
            'type' => 'audit',
            'name' => $data['name'] ?? null,
            'email' => $data['email'] ?? null,
            'data' => ['url' => $result['url'], 'score' => $result['score'], 'checks' => $result['checks']],
        ]);
        return redirect()->route('audit')->with('audit_result', $result)
            ->with('success', 'Your free audit estimate is ready below.');
    }
}
