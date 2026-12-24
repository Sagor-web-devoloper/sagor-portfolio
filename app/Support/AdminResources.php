<?php
namespace App\Support;
use App\Models\BlogPost;
use App\Models\ChatbotAnswer;
use App\Models\ClientProject;
use App\Models\Faq;
use App\Models\PricingPlan;
use App\Models\Project;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\User;

/**
 * Generic admin CRUD definitions.
 * Field: name, label, type (text|textarea|number|checkbox|json|select|email|password|url|datetime),
 * required, options (for select). JSON fields accept a JSON string or one item per line in the form.
 */
class AdminResources
{
    public static function all(): array
    {
        $f = fn (string $name, string $label, string $type = 'text', bool $required = false, array $options = []) =>
            array_filter(['name' => $name, 'label' => $label, 'type' => $type, 'required' => $required, 'options' => $options],
                fn ($v) => $v !== [] && $v !== false) + ['required' => $required];

        return [
            'projects' => ['label' => 'Projects', 'model' => Project::class, 'title_field' => 'title', 'fields' => [
                $f('title', 'Title', 'text', true), $f('slug', 'Slug (blank = auto)'),
                $f('category', 'Category'), $f('summary', 'Summary', 'textarea'),
                $f('description', 'Description', 'textarea'), $f('problem', 'Problem', 'textarea'),
                $f('process', 'Process', 'textarea'), $f('solution', 'Solution', 'textarea'),
                $f('result', 'Result', 'textarea'), $f('technologies', 'Technologies (one per line)', 'json'),
                $f('image', 'Image path'), $f('gallery', 'Gallery image paths (one per line)', 'json'),
                $f('live_url', 'Live URL', 'url'), $f('is_concept', 'Concept project', 'checkbox'),
                $f('is_featured', 'Featured on homepage', 'checkbox'), $f('sort', 'Sort order', 'number'),
            ]],
            'blog' => ['label' => 'Blog Posts', 'model' => BlogPost::class, 'title_field' => 'title', 'fields' => [
                $f('title', 'Title', 'text', true), $f('slug', 'Slug (blank = auto)'),
                $f('excerpt', 'Excerpt', 'textarea'), $f('body', 'Body (HTML)', 'textarea'),
                $f('category', 'Category'), $f('tags', 'Tags (one per line)', 'json'),
                $f('image', 'Image path'), $f('meta_title', 'Meta title'),
                $f('meta_description', 'Meta description', 'textarea'), $f('focus_keyword', 'Focus keyword'),
                $f('is_published', 'Published', 'checkbox'), $f('published_at', 'Published at', 'datetime'),
            ]],
            'services' => ['label' => 'Services', 'model' => Service::class, 'title_field' => 'title', 'fields' => [
                $f('title', 'Title', 'text', true), $f('slug', 'Slug (blank = auto)'),
                $f('icon', 'Icon name'), $f('description', 'Description', 'textarea'),
                $f('features', 'Features (one per line)', 'json'),
                $f('price_bdt', 'Starting price (BDT)', 'number'), $f('price_usd', 'Starting price (USD)', 'number'),
                $f('sort', 'Sort order', 'number'), $f('is_active', 'Active', 'checkbox'),
            ]],
            'pricing' => ['label' => 'Pricing Plans', 'model' => PricingPlan::class, 'title_field' => 'name', 'fields' => [
                $f('name', 'Name', 'text', true),
                $f('price_bdt', 'Price (BDT)', 'number'), $f('price_usd', 'Price (USD)', 'number'),
                $f('period', 'Period (e.g. one-time, /month)'), $f('features', 'Features (one per line)', 'json'),
                $f('is_popular', 'Most popular', 'checkbox'), $f('sort', 'Sort order', 'number'),
            ]],
            'testimonials' => ['label' => 'Testimonials', 'model' => Testimonial::class, 'title_field' => 'name', 'fields' => [
                $f('name', 'Name', 'text', true), $f('role', 'Role'), $f('company', 'Company'),
                $f('quote', 'Quote', 'textarea', true), $f('rating', 'Rating (1-5)', 'number'),
                $f('is_sample', 'Sample (placeholder)', 'checkbox'), $f('is_active', 'Active / visible', 'checkbox'),
            ]],
            'faqs' => ['label' => 'FAQs', 'model' => Faq::class, 'title_field' => 'question', 'fields' => [
                $f('question', 'Question', 'text', true), $f('answer', 'Answer', 'textarea', true),
                $f('sort', 'Sort order', 'number'), $f('is_active', 'Active', 'checkbox'),
            ]],
            'chatbot-answers' => ['label' => 'Chatbot Answers', 'model' => ChatbotAnswer::class, 'title_field' => 'keyword', 'fields' => [
                $f('keyword', 'Keywords (comma separated)', 'text', true), $f('answer', 'Answer', 'textarea', true),
                $f('sort', 'Sort order', 'number'), $f('is_active', 'Active', 'checkbox'),
            ]],
            'users' => ['label' => 'Users', 'model' => User::class, 'title_field' => 'name', 'admin_only' => true, 'fields' => [
                $f('name', 'Name', 'text', true), $f('email', 'Email', 'email', true),
                $f('role', 'Role', 'select', true, ['admin', 'editor', 'client']),
                $f('password', 'Password (blank = keep current)', 'password'),
            ]],
            'clients' => ['label' => 'Client Projects', 'model' => ClientProject::class, 'title_field' => 'title', 'fields' => [
                $f('user_id', 'Client user ID', 'number', true), $f('title', 'Title', 'text', true),
                $f('description', 'Description', 'textarea'), $f('progress', 'Progress % (0-100)', 'number'),
                $f('status', 'Status', 'select', true, ['in_progress', 'review', 'completed', 'on_hold']),
            ]],
        ];
    }

    public static function get(string $resource): ?array
    {
        return static::all()[$resource] ?? null;
    }

    public static function names(): array
    {
        return array_keys(static::all());
    }
}
