<?php
namespace Tests\Feature;
use App\Models\BlogPost;
use App\Models\ChatbotAnswer;
use App\Models\Lead;
use App\Models\Message;
use App\Models\Project;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    private function seedBasics(): void
    {
        Service::create(['title' => 'Business Website', 'slug' => 'business-website', 'price_bdt' => 15000, 'price_usd' => 300, 'is_active' => true]);
        Project::create(['title' => 'NIIMS', 'slug' => 'niims', 'category' => 'Custom Software', 'summary' => 'Institute system', 'is_featured' => true]);
        BlogPost::create(['title' => 'Hello SEO', 'slug' => 'hello-seo', 'excerpt' => 'Intro', 'body' => '<p>Body</p>', 'is_published' => true, 'published_at' => now()->subDay()]);
        ChatbotAnswer::create(['keyword' => 'price,cost', 'answer' => 'Prices start at ৳8,000.', 'is_active' => true]);
    }

    public function test_public_pages_return_200(): void
    {
        $this->seedBasics();
        foreach (['/', '/work', '/work/niims', '/blog', '/blog/hello-seo', '/contact', '/audit', '/search?q=NIIMS'] as $url) {
            $this->get($url)->assertStatus(200);
        }
    }

    public function test_contact_store_and_honeypot_reject(): void
    {
        $this->post('/contact', ['name' => 'A', 'email' => 'a@example.com', 'subject' => 'Hi', 'body' => 'Hello'])
            ->assertRedirect();
        $this->assertDatabaseHas('messages', ['email' => 'a@example.com']);

        $this->post('/contact', ['name' => 'Bot', 'email' => 'bot@example.com', 'body' => 'spam', 'website_url_hp' => 'http://spam.example'])
            ->assertSessionHasErrors('website_url_hp');
        $this->assertDatabaseMissing('messages', ['email' => 'bot@example.com']);
        $this->assertSame(1, Message::count());
    }

    public function test_quote_lead_store(): void
    {
        $this->post('/quote', ['name' => 'B', 'email' => 'b@example.com', 'phone' => '01700000000', 'service' => 'Business Website', 'message' => 'Need a site'])
            ->assertRedirect();
        $lead = Lead::where('type', 'quote')->first();
        $this->assertNotNull($lead);
        $this->assertSame('Business Website', $lead->data['service']);
    }

    public function test_newsletter_booking_lead_magnet_store(): void
    {
        $this->post('/newsletter', ['email' => 'n@example.com'])->assertRedirect();
        $this->post('/book-call', ['name' => 'C', 'email' => 'c@example.com', 'date' => '2026-12-30', 'time' => '10:00'])->assertRedirect();
        $this->post('/lead-magnet', ['name' => 'D', 'email' => 'd@example.com'])->assertRedirect();
        $this->assertSame(3, Lead::count());
    }

    public function test_audit_rejects_private_ip(): void
    {
        $this->post('/audit', ['url' => 'http://127.0.0.1/admin'])->assertSessionHasErrors('url');
        $this->assertSame(0, Lead::where('type', 'audit')->count());
    }

    public function test_chatbot_json_reply_and_fallback(): void
    {
        $this->seedBasics();
        $this->postJson('/chatbot', ['message' => 'What is the price?'])
            ->assertOk()->assertJson(['reply' => 'Prices start at ৳8,000.']);
        $this->postJson('/chatbot', ['message' => 'something unknown xyz'])
            ->assertOk()->assertJsonStructure(['reply']);
    }

    public function test_sitemap(): void
    {
        $this->seedBasics();
        $response = $this->get('/sitemap.xml');
        $response->assertOk();
        $this->assertStringContainsString('/work/niims', $response->getContent());
        $this->assertStringContainsString('application/xml', $response->headers->get('Content-Type'));
    }

    public function test_admin_login_and_dashboard_auth(): void
    {
        $admin = User::factory()->admin()->create(['email' => 'admin@test.local', 'password' => 'secret-password']);
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->post('/admin/login', ['email' => 'admin@test.local', 'password' => 'secret-password'])
            ->assertRedirect('/admin');
        $this->actingAs($admin)->get('/admin')->assertStatus(200);
    }

    public function test_client_cannot_access_admin_and_editor_cannot_access_settings(): void
    {
        $client = User::factory()->create(['role' => 'client']);
        $this->actingAs($client)->get('/admin')->assertForbidden();
        $editor = User::factory()->editor()->create();
        $this->actingAs($editor)->get('/admin')->assertStatus(200);
        $this->actingAs($editor)->get('/admin/settings')->assertForbidden();
        $this->actingAs($editor)->get('/admin/users')->assertForbidden();
        $this->actingAs($editor)->get('/admin/backup')->assertForbidden();
    }

    public function test_project_crud_as_admin(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->post('/admin/projects', [
            'title' => 'New Project', 'category' => 'WordPress', 'summary' => 'Sum',
            'technologies' => "WordPress\nSEO", 'is_featured' => '1',
        ])->assertRedirect('/admin/projects');
        $project = Project::where('title', 'New Project')->first();
        $this->assertNotNull($project);
        $this->assertSame('new-project', $project->slug);
        $this->assertSame(['WordPress', 'SEO'], $project->technologies);
        $this->assertTrue($project->is_featured);

        $this->actingAs($admin)->put('/admin/projects/' . $project->id, [
            'title' => 'Renamed Project', 'slug' => 'renamed-project',
        ])->assertRedirect('/admin/projects');
        $this->assertDatabaseHas('projects', ['slug' => 'renamed-project']);

        $this->actingAs($admin)->delete('/admin/projects/' . $project->id)->assertRedirect('/admin/projects');
        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
    }

    public function test_settings_update_and_backup_as_admin(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->post('/admin/settings', ['settings' => [
            'site_name' => 'My Site', 'offer_banner_enabled' => '1', 'unknown_key' => 'x',
        ]])->assertRedirect();
        $this->assertDatabaseHas('settings', ['key' => 'site_name', 'value' => 'My Site']);
        $this->assertDatabaseMissing('settings', ['key' => 'unknown_key']);

        $response = $this->actingAs($admin)->get('/admin/backup');
        $response->assertOk();
        $this->assertStringContainsString('attachment', $response->headers->get('Content-Disposition'));
    }

    public function test_portal_login_and_dashboard(): void
    {
        $client = User::factory()->create(['role' => 'client', 'email' => 'client@test.local', 'password' => 'client-password']);
        $this->get('/portal')->assertRedirect('/portal/login');
        $this->post('/portal/login', ['email' => 'client@test.local', 'password' => 'client-password'])
            ->assertRedirect('/portal');
        $this->actingAs($client)->get('/portal')->assertStatus(200);
    }

    public function test_livewire_quote_calculator_and_work_filter(): void
    {
        $this->seedBasics();
        $service = Service::first();
        Livewire::test(\App\Livewire\QuoteCalculator::class)
            ->set('serviceId', $service->id)
            ->set('selectedFeatures', ['logo'])
            ->set('name', 'E')->set('email', 'e@example.com')
            ->call('save')->assertSet('saved', true);
        $lead = Lead::where('type', 'quote')->first();
        $this->assertSame(18000, $lead->data['estimate_low']); // 15000 + 3000 logo

        Livewire::test(\App\Livewire\WorkFilter::class)
            ->set('category', 'Custom Software')->assertSee('NIIMS')
            ->set('search', 'no-such-project')->assertSee('No projects match');
    }

    public function test_security_headers_present(): void
    {
        $this->get('/')->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN');
    }
}
