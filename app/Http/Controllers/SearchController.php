<?php
namespace App\Http\Controllers;
use App\Http\Controllers\Concerns\RendersViews;
use App\Models\BlogPost;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Http\Request;
class SearchController extends Controller
{
    use RendersViews;
    public function __invoke(Request $request)
    {
        $q = trim($request->string('q')->toString());
        $like = '%' . $q . '%';
        return $this->renderView('search', [
            'q' => $q,
            'projects' => $q === '' ? collect() : Project::where('title', 'like', $like)->orWhere('summary', 'like', $like)->orderBy('sort')->get(),
            'posts' => $q === '' ? collect() : BlogPost::published()->where(fn ($w) => $w->where('title', 'like', $like)->orWhere('excerpt', 'like', $like))->latest('published_at')->get(),
            'services' => $q === '' ? collect() : Service::where('is_active', true)->where(fn ($w) => $w->where('title', 'like', $like)->orWhere('description', 'like', $like))->orderBy('sort')->get(),
        ]);
    }
}
