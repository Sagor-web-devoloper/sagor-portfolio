<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Concerns\RendersViews;
use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\Message;
use Illuminate\Http\Request;
class InboxController extends Controller
{
    use RendersViews;
    public function messages()
    {
        return $this->renderView('admin.messages', [
            'messages' => Message::latest()->paginate(20),
        ]);
    }
    public function markMessageRead(Message $message)
    {
        $message->update(['is_read' => true]);
        return back()->with('success', 'Message marked as read.');
    }
    public function leads(Request $request)
    {
        return $this->renderView('admin.leads', [
            'leads' => Lead::when($request->filled('type'), fn ($q) => $q->where('type', $request->string('type')))
                ->latest()->paginate(20)->withQueryString(),
            'types' => ['quote', 'audit', 'newsletter', 'booking', 'lead_magnet'],
            'activeType' => $request->string('type')->toString(),
        ]);
    }
    public function markLeadRead(Lead $lead)
    {
        $lead->update(['is_read' => true]);
        return back()->with('success', 'Lead marked as read.');
    }
}
