<?php
namespace App\Http\Controllers;
use App\Models\BlogPost;
use App\Models\Project;
class SitemapController extends Controller
{
    public function __invoke()
    {
        $urls = [
            ['loc' => route('home'), 'priority' => '1.0'],
            ['loc' => route('work'), 'priority' => '0.9'],
            ['loc' => route('blog'), 'priority' => '0.8'],
            ['loc' => route('contact'), 'priority' => '0.7'],
            ['loc' => route('audit'), 'priority' => '0.7'],
        ];
        foreach (Project::orderBy('sort')->get() as $p) {
            $urls[] = ['loc' => route('project.show', $p->slug), 'lastmod' => $p->updated_at?->toAtomString(), 'priority' => '0.8'];
        }
        foreach (BlogPost::published()->latest('published_at')->get() as $p) {
            $urls[] = ['loc' => route('blog.show', $p->slug), 'lastmod' => ($p->published_at ?? $p->updated_at)?->toAtomString(), 'priority' => '0.7'];
        }
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
            . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $u) {
            $xml .= '  <url><loc>' . e($u['loc']) . '</loc>'
                . (!empty($u['lastmod']) ? '<lastmod>' . e($u['lastmod']) . '</lastmod>' : '')
                . '<priority>' . $u['priority'] . '</priority></url>' . "\n";
        }
        $xml .= '</urlset>';
        return response($xml, 200)->header('Content-Type', 'application/xml');
    }
}
