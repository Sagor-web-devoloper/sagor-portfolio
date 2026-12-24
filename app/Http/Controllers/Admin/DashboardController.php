<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Concerns\RendersViews;
use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\ClientProject;
use App\Models\Lead;
use App\Models\Message;
use App\Models\Project;
use App\Models\Service;
class DashboardController extends Controller
{
    use RendersViews;
    public function __invoke()
    {
        return $this->renderView('admin.dashboard', [
            'counts' => [
                'projects' => Project::count(),
                'blog_posts' => BlogPost::count(),
                'services' => Service::count(),
                'client_projects' => ClientProject::count(),
                'unread_messages' => Message::where('is_read', false)->count(),
                'unread_leads' => Lead::where('is_read', false)->count(),
            ],
            'recentMessages' => Message::latest()->take(5)->get(),
            'recentLeads' => Lead::latest()->take(5)->get(),
        ]);
    }
}
