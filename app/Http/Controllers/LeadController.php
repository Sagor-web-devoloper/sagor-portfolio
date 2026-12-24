<?php
namespace App\Http\Controllers;
use App\Models\Lead;
use Illuminate\Http\Request;
class LeadController extends Controller
{
    public function quote(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'service' => ['nullable', 'string', 'max:160'],
            'budget' => ['nullable', 'string', 'max:80'],
            'message' => ['nullable', 'string', 'max:5000'],
            'website_url_hp' => ['prohibited'],
        ]);
        return $this->save('quote', $data, 'Thanks! Your quote request is received. I will reply with an estimate soon.');
    }
    public function booking(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'date' => ['nullable', 'date'],
            'time' => ['nullable', 'string', 'max:20'],
            'message' => ['nullable', 'string', 'max:2000'],
            'website_url_hp' => ['prohibited'],
        ]);
        return $this->save('booking', $data, 'Thanks! Your call request is received. I will confirm the time soon.');
    }
    public function newsletter(Request $request)
    {
        $data = $request->validate([
            'name' => ['nullable', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'website_url_hp' => ['prohibited'],
        ]);
        return $this->save('newsletter', $data, 'Subscribed! Welcome aboard.');
    }
    public function leadMagnet(Request $request)
    {
        $data = $request->validate([
            'name' => ['nullable', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'website_url_hp' => ['prohibited'],
        ]);
        return $this->save('lead_magnet', $data, 'Thanks! Check your email / WhatsApp for the free resource.');
    }
    private function save(string $type, array $data, string $message)
    {
        unset($data['website_url_hp']);
        Lead::create([
            'type' => $type,
            'name' => $data['name'] ?? null,
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'data' => array_diff_key($data, array_flip(['name', 'email', 'phone'])),
        ]);
        return back()->with('success', $message);
    }
}
