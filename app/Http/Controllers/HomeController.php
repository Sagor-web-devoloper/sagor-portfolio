<?php
namespace App\Http\Controllers;
use App\Http\Controllers\Concerns\RendersViews;
use App\Models\BlogPost;
use App\Models\Faq;
use App\Models\PricingPlan;
use App\Models\Project;
use App\Models\Service;
use App\Models\Testimonial;
class HomeController extends Controller
{
    use RendersViews;
    public function index()
    {
        return $this->renderView('home', [
            'services' => Service::where('is_active', true)->orderBy('sort')->get(),
            'featuredProjects' => Project::where('is_featured', true)->orderBy('sort')->take(6)->get(),
            // Active only; sample testimonials are seeded inactive and carry is_sample so the view can label them if ever activated.
            'testimonials' => Testimonial::where('is_active', true)->latest()->get(),
            'pricing' => PricingPlan::orderBy('sort')->get(),
            'faqs' => Faq::where('is_active', true)->orderBy('sort')->get(),
            'latestPosts' => BlogPost::published()->latest('published_at')->take(3)->get(),
        ]);
    }
}
