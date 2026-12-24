<?php
namespace App\Http\Controllers;
use App\Http\Controllers\Concerns\RendersViews;
use App\Models\Project;
use Illuminate\Http\Request;
class WorkController extends Controller
{
    use RendersViews;
    public function index(Request $request)
    {
        $projects = Project::query()
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->string('category')))
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($w) => $w
                ->where('title', 'like', '%'.$request->string('q').'%')
                ->orWhere('summary', 'like', '%'.$request->string('q').'%')
                ->orWhere('category', 'like', '%'.$request->string('q').'%')))
            ->orderBy('sort')->get();
        return $this->renderView('work.index', [
            'projects' => $projects,
            'categories' => Project::whereNotNull('category')->distinct()->pluck('category'),
            'activeCategory' => $request->string('category')->toString(),
            'search' => $request->string('q')->toString(),
        ]);
    }
    public function show(string $slug)
    {
        $project = Project::where('slug', $slug)->firstOrFail();
        $related = Project::where('id', '!=', $project->id)
            ->when($project->category, fn ($q) => $q->where('category', $project->category))
            ->orderBy('sort')->take(3)->get();
        return $this->renderView('work.show', ['project' => $project, 'related' => $related]);
    }
}
