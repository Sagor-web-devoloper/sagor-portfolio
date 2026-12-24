<?php
namespace App\Http\Controllers;
use App\Http\Controllers\Concerns\RendersViews;
use App\Models\Message;
use App\Support\Settings;
use Illuminate\Http\Request;
class ContactController extends Controller
{
    use RendersViews;
    public function index()
    {
        return $this->renderView('contact', ['settings' => Settings::all()]);
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'subject' => ['nullable', 'string', 'max:200'],
            'body' => ['required', 'string', 'max:5000'],
            'website_url_hp' => ['prohibited'],
        ]);
        unset($data['website_url_hp']);
        Message::create($data);
        return back()->with('success', 'Thanks for your message. I will reply soon, in shaa Allah.');
    }
}
