<?php
namespace App\Http\Controllers;
use App\Http\Controllers\Concerns\RendersViews;
use App\Models\BlogPost;
use Illuminate\Http\Request;
class BlogController extends Controller
{
    use RendersViews;
    public function index(Request $request)
    {
        $posts = BlogPost::published()
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->string('category')))
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($w) => $w
                ->where('title', 'like', '%'.$request->string('q').'%')
                ->orWhere('excerpt', 'like', '%'.$request->string('q').'%')
                ->orWhere('body', 'like', '%'.$request->string('q').'%')))
            ->latest('published_at')->paginate(9)->withQueryString();
        return $this->renderView('blog.index', [
            'posts' => $posts,
            'categories' => BlogPost::published()->whereNotNull('category')->distinct()->pluck('category'),
            'activeCategory' => $request->string('category')->toString(),
            'search' => $request->string('q')->toString(),
        ]);
    }
    public function show(string $slug)
    {
        $post = BlogPost::published()->where('slug', $slug)->firstOrFail();
        $related = BlogPost::published()->where('id', '!=', $post->id)
            ->when($post->category, fn ($q) => $q->where('category', $post->category))
            ->latest('published_at')->take(3)->get();
        return $this->renderView('blog.show', ['post' => $post, 'related' => $related]);
    }
}
