<?php
namespace Database\Seeders;
use App\Models\BlogPost;
use App\Models\ChatbotAnswer;
use App\Models\ClientProject;
use App\Models\Faq;
use App\Models\Milestone;
use App\Models\PricingPlan;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\User;
use App\Support\Settings;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Seed data for Md Sagor Hossain's portfolio.
 * SECURITY: Admin and demo client passwords must be supplied
 * through environment variables. Never hardcode credentials here.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->users();
        $this->settings();
        $this->services();
        $this->pricing();
        $this->projects();
        $this->blog();
        $this->testimonials();
        $this->faqs();
        $this->chatbot();
    }

    private function users(): void
    {
    $adminPassword = env('ADMIN_PASSWORD');

if (empty($adminPassword)) {
    throw new RuntimeException(
        'ADMIN_PASSWORD must be set in your environment before seeding.'
    );
}

User::updateOrCreate(
    ['email' => 'sagorkin909@gmail.com'],
    [
        'name' => 'Md Sagor Hossain',
        'role' => 'admin',
        'password' => Hash::make($adminPassword),
    ]
);
        $clientPassword = env('DEMO_CLIENT_PASSWORD');

if (empty($clientPassword)) {
    throw new RuntimeException(
        'DEMO_CLIENT_PASSWORD must be set before seeding the demo client.'
    );
}

$client = User::updateOrCreate(
    ['email' => 'client@example.com'],
    [
        'name' => 'Demo Client',
        'role' => 'client',
        'password' => Hash::make($clientPassword),
    ]
);
        $project = ClientProject::updateOrCreate(
            ['user_id' => $client->id, 'title' => 'Demo Business Website'],
            ['description' => 'Demo client project so the portal can be previewed. Replace with real client work.',
             'progress' => 60, 'status' => 'in_progress']
        );
        foreach (['Requirements & sitemap', 'Homepage design approved', 'Inner pages development', 'Content upload', 'Launch & training'] as $i => $title) {
            Milestone::updateOrCreate(
                ['client_project_id' => $project->id, 'title' => $title],
                ['is_done' => $i < 3, 'sort' => $i + 1]
            );
        }
    }

    private function settings(): void
    {
        $settings = [
            'site_name' => 'Md Sagor Hossain — Web Developer & Designer',
            'owner_name' => 'Md Sagor Hossain',
            'tagline' => 'Websites that help your business grow',
            'hero_title' => 'I build fast, beautiful websites for growing businesses',
            'hero_subtitle' => 'WordPress, WooCommerce, Laravel and SEO — one person, full responsibility, clear communication in Bangla and English.',
            'about_text' => 'Assalamu alaikum, I am Md Sagor Hossain, a web developer and designer with 5+ years of experience, based in Bamondanga Bazar area. I help small businesses, institutes and online sellers get a professional website that loads fast, looks trustworthy and brings real enquiries — not just a pretty page. From landing pages and WordPress business sites to WooCommerce stores, custom Laravel software (like institute/LMS/POS systems), logo and brand identity, and full SEO including white-hat backlink work, I handle the complete job and explain every step in simple language.',
            'photo' => 'images/sagor.jpg',
            'whatsapp' => '+8801704907407',
            'email' => 'sagorking909@gmail.com',
            'phone' => '+8801704907407',
            'location' => 'Bamondanga Bazar, Bangladesh',
            'facebook' => 'https://www.facebook.com/sagorfreelancerbd',
            'linkedin' => 'https://www.linkedin.com/in/md-sagor-hossain-wordpress/',
            'github' => 'https://github.com/Sagor-web-devoloper',
            'fiverr' => 'https://www.fiverr.com/sagor_writer',
            'telegram' => 'https://t.me/sagorking1',
            'offer_banner_enabled' => '1',
            'offer_banner_text' => 'Limited offer: free website audit + free consultation this month. Message on WhatsApp to book your slot.',
            'analytics_id' => '',
            'right_click_protection' => '0',
            'years_experience' => '5',
            'projects_done' => '',   // fill with real number from admin settings
            'happy_clients' => '',   // fill with real number from admin settings
            'cv_file' => '',
            'meta_title' => 'Md Sagor Hossain | Web Developer & Designer — WordPress, WooCommerce, Laravel, SEO',
            'meta_description' => 'Portfolio of Md Sagor Hossain: WordPress and WooCommerce websites, custom Laravel software, logo & brand identity and SEO services for businesses in Bangladesh and worldwide.',
        ];
        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
        Settings::flush();
    }

    private function services(): void
    {
        // [title, icon, bdt, usd, description, features]
        $services = [
            ['Landing Page Design', 'rocket', 8000, 150, 'A focused one-page website for a product, course or campaign that turns visitors into calls and WhatsApp messages.', ['Custom design, mobile-first', 'WhatsApp & call buttons', 'Lead form + Google Map', 'Basic on-page SEO', 'Fast loading']],
            ['Business Website (WordPress)', 'briefcase', 15000, 300, 'A complete professional website for your company, shop or institute that you can update yourself.', ['Up to 8 pages', 'Easy admin panel training', 'Contact form + WhatsApp chat', 'On-page SEO setup', 'Speed optimization']],
            ['WooCommerce E-commerce Store', 'cart', 25000, 500, 'A full online shop with products, cart, checkout and payment options for Bangladesh and worldwide.', ['Product & category setup', 'bKash / card payment guidance', 'Delivery & coupon setup', 'Order management training', 'E-commerce SEO basics']],
            ['Custom Web Application (Laravel)', 'code', 50000, 1000, 'Custom software for your business: institute management, LMS, POS, inventory or any workflow you run on paper today.', ['Requirements analysis first', 'Role-based admin panel', 'Reports & data export', 'Secure login system', 'Training + documentation']],
            ['Logo & Brand Identity', 'palette', 3000, 50, 'A clean, memorable logo and brand look for your business, shop or Facebook page.', ['3 initial concepts', 'Vector source files (AI/EPS)', 'PNG, JPG, PDF formats', 'Brand color & font guide', 'Social media profile kit']],
            ['SEO Services (incl. Backlinks)', 'search', 10000, 200, 'Technical, on-page, off-page and local SEO with white-hat backlink building. No fake promises — clear monthly reporting.', ['Keyword research', 'Technical & on-page SEO', 'White-hat backlink building', 'Local / Google Business SEO', 'Monthly progress report']],
            ['Website Redesign', 'refresh', 12000, 250, 'Your old website, rebuilt modern, fast and mobile-friendly without losing your content or Google ranking.', ['Modern responsive design', 'Content migration', 'Redirect & SEO safety', 'Speed improvement']],
            ['Speed Optimization', 'bolt', 5000, 100, 'Make a slow WordPress site load fast: caching, image compression, database cleanup and Core Web Vitals fixes.', ['Before/after speed report', 'Image optimization', 'Caching setup', 'Core Web Vitals fixes']],
            ['Hosting & Domain Setup', 'server', 2000, 40, 'Domain, hosting, SSL and business email set up correctly from day one.', ['Domain & hosting guidance', 'Free SSL setup', 'Business email setup', 'Backup configuration']],
            ['Social Media Design', 'share', 3000, 60, 'Facebook/Instagram post, cover and ad creatives that match your brand.', ['Post & cover design pack', 'Ad creative design', 'Brand-matched templates']],
            ['Print Design', 'print', 2000, 40, 'Business card, banner, leaflet, brochure and signboard designs ready for print.', ['Print-ready files', 'Business card & banner', 'Leaflet / brochure']],
            ['CV / Resume Design', 'file', 1000, 20, 'A professional, ATS-friendly CV that presents your skills clearly.', ['Modern clean layout', 'ATS-friendly format', 'PDF + editable file']],
            ['Facebook Page Setup', 'facebook', 3000, 60, 'Complete professional Facebook page: profile, cover, about, services, shop and auto-replies.', ['Page branding', 'Services & shop setup', 'Auto-reply messages', 'Posting guidance']],
            ['Website Maintenance', 'shield', 3000, 60, 'Monthly care so your site stays secure, updated and backed up. Price is per month.', ['Updates & backups', 'Security monitoring', 'Small content changes', 'Monthly report']],
            ['SEO Blog Writing (per article)', 'pen', 1500, 30, 'Human, reader-friendly SEO articles with proper heading structure, keywords and meta data.', ['2,500+ words', 'Keyword research', 'Meta title & description', 'Internal linking suggestions']],
            ['Social Media Package (monthly)', 'megaphone', 8000, 160, 'Monthly content design and posting support for your Facebook page.', ['12 post designs / month', 'Caption writing support', 'Cover & profile updates']],
        ];
        foreach ($services as $i => [$title, $icon, $bdt, $usd, $desc, $features]) {
            Service::updateOrCreate(['slug' => Str::slug($title)], [
                'title' => $title, 'icon' => $icon, 'description' => $desc, 'features' => $features,
                'price_bdt' => $bdt, 'price_usd' => $usd, 'sort' => $i + 1, 'is_active' => true,
            ]);
        }
    }

    private function pricing(): void
    {
        $plans = [
            ['Basic', 15000, 300, 'one-time', false, ['Business website up to 5 pages', 'Mobile-friendly design', 'Contact form + WhatsApp button', 'Basic on-page SEO', '1 revision round']],
            ['Standard', 25000, 500, 'one-time', true, ['Website or WooCommerce store up to 10 pages', 'Payment & delivery setup guidance', 'Blog + SEO setup', 'Speed optimization', 'Admin training session', '2 revision rounds']],
            ['Premium', 50000, 1000, 'one-time', false, ['Custom Laravel application or large store', 'Admin panel & user roles', 'Reports and integrations', 'Priority support (1 month)', 'Full documentation & training']],
        ];
        foreach ($plans as $i => [$name, $bdt, $usd, $period, $popular, $features]) {
            PricingPlan::updateOrCreate(['name' => $name], [
                'price_bdt' => $bdt, 'price_usd' => $usd, 'period' => $period,
                'features' => $features, 'is_popular' => $popular, 'sort' => $i + 1,
            ]);
        }
    }

    private function projects(): void
    {
        $projects = [
            [
                'title' => 'NIIMS — Institute Management System', 'category' => 'Custom Software',
                'summary' => 'A Laravel-based management system for an IT institute: students, courses, fees and results in one secure panel.',
                'description' => 'NIIMS is a real custom software project built with Laravel and MySQL for managing an IT training institute. It replaces paper registers and scattered spreadsheets with one role-based system.',
                'problem' => 'Student records, course batches, fee collection and results were maintained manually, which was slow and error-prone.',
                'process' => 'Requirements were collected from the institute workflow first, then the database and admin panel were designed, built in modules, and tested with real-style data before delivery.',
                'solution' => 'A secure Laravel application with role-based access (admin, staff), student and course management, fee tracking and printable reports.',
                'result' => 'Daily institute work became faster and searchable, with data kept in one backed-up place instead of paper files.',
                'technologies' => ['Laravel', 'MySQL', 'Tailwind CSS', 'Livewire'],
                'image' => 'images/projects/niims-dashboard.svg', 'is_concept' => false, 'is_featured' => true,
            ],
            [
                'title' => 'Concept: WooCommerce Fashion Store', 'category' => 'E-commerce',
                'summary' => 'Concept design for a Bangladeshi fashion shop selling through WooCommerce with bKash payment and cash on delivery.',
                'description' => 'A concept project showing how a clothing shop can move from Facebook-only selling to its own online store.',
                'problem' => 'Facebook-only sellers lose orders in messy inboxes and cannot build a customer list they own.',
                'process' => 'Designed product, category and checkout flows first, then built the store structure with delivery zones and coupons.',
                'solution' => 'WooCommerce store with mobile-first product pages, WhatsApp order support and clear delivery charges.',
                'result' => 'Concept outcome: a ready-to-launch store structure a real shop can adopt. Marked as concept, not a client project.',
                'technologies' => ['WordPress', 'WooCommerce', 'Elementor'],
                'image' => 'images/projects/ecommerce-concept.svg', 'is_concept' => true, 'is_featured' => true,
            ],
            [
                'title' => 'Concept: Logo & Brand Identity Pack', 'category' => 'Branding',
                'summary' => 'Concept brand identity: logo, colors, typography and social media kit for a small business.',
                'description' => 'A concept identity pack showing the full deliverable set a client receives: primary logo, variations, color palette and usage guide.',
                'problem' => 'Many small businesses use a random logo with no consistent colors, so customers do not remember them.',
                'process' => 'Started from the business name and audience, sketched directions, then refined one direction into a full system.',
                'solution' => 'Vector logo with light/dark versions, brand colors, fonts and ready social media templates.',
                'result' => 'Concept outcome: a consistent brand look across shop sign, Facebook page and packaging. Marked as concept.',
                'technologies' => ['Adobe Illustrator', 'Photoshop'],
                'image' => 'images/projects/logo-brand-concept.svg', 'is_concept' => true, 'is_featured' => true,
            ],
            [
                'title' => 'Concept: WordPress Business Website', 'category' => 'WordPress',
                'summary' => 'Concept corporate website for a service company with services, team, blog and quote-request form.',
                'description' => 'A concept business website structure that service companies can use to get enquiries from Google and Facebook.',
                'problem' => 'Service companies without a website depend only on referrals and look less trustworthy than competitors online.',
                'process' => 'Planned sitemap and page content around customer questions, then designed homepage and service pages.',
                'solution' => 'Fast WordPress site with service pages, testimonials section, blog and WhatsApp enquiry flow.',
                'result' => 'Concept outcome: a complete enquiry-focused website blueprint. Marked as concept.',
                'technologies' => ['WordPress', 'SEO', 'Tailwind CSS'],
                'image' => 'images/projects/wordpress-concept.svg', 'is_concept' => true, 'is_featured' => false,
            ],
            [
                'title' => 'Concept: SEO Growth Case Study', 'category' => 'SEO',
                'summary' => 'Concept SEO case study layout: keyword research, on-page fixes, content and white-hat backlinks with monthly reporting.',
                'description' => 'A concept case study showing the exact SEO process and report format clients receive. Numbers are illustrative placeholders, not real client results.',
                'problem' => 'Business websites often get no Google traffic because of missing keywords, slow pages and zero authority links.',
                'process' => 'Audit first, then keyword mapping, technical and on-page fixes, content plan and gradual white-hat backlink building.',
                'solution' => 'A month-by-month SEO system with transparent reporting of rankings, traffic and work done.',
                'result' => 'Concept outcome: clients see exactly what work is done each month. No ranking guarantees are made. Marked as concept.',
                'technologies' => ['Technical SEO', 'Keyword Research', 'Backlink Building'],
                'image' => 'images/projects/seo-concept.svg', 'is_concept' => true, 'is_featured' => false,
            ],
            [
                'title' => 'Concept: Online Course / LMS Platform', 'category' => 'Custom Software',
                'summary' => 'Concept learning platform with courses, student dashboard, quizzes and certificates.',
                'description' => 'A concept LMS showing how a coaching center or institute can sell and deliver courses online.',
                'problem' => 'Institutes sharing videos through Facebook groups cannot track students, payments or progress.',
                'process' => 'Mapped student, teacher and admin journeys, then designed course, lesson and quiz modules.',
                'solution' => 'Laravel LMS concept with enrollment, progress tracking and certificate generation.',
                'result' => 'Concept outcome: a clear product blueprint ready to build for a real institute. Marked as concept.',
                'technologies' => ['Laravel', 'MySQL', 'Livewire'],
                'image' => 'images/projects/lms-concept.svg', 'is_concept' => true, 'is_featured' => true,
            ],
        ];
        foreach ($projects as $i => $p) {
            Project::updateOrCreate(['slug' => Str::slug($p['title'])], $p + [
                'gallery' => [], 'live_url' => null, 'sort' => $i + 1,
            ]);
        }
    }

    private function blog(): void
    {
        $posts = [
            [
                'title' => 'How Much Does a Website Cost in Bangladesh? (Honest 2026 Guide)',
                'category' => 'Web Development',
                'excerpt' => 'Landing page, business website, online shop or custom software — real starting prices in BDT and what actually changes the cost.',
                'focus_keyword' => 'website cost in bangladesh',
                'tags' => ['website price', 'wordpress', 'bangladesh', 'small business'],
                'body' => '<h2>Short answer</h2><p>A simple landing page in Bangladesh usually starts around ৳8,000, a complete business website around ৳15,000, an online shop around ৳25,000, and custom software from ৳50,000. These are starting points, not fixed prices.</p><h2>What changes the price?</h2><p>Number of pages, custom design versus template, payment gateway, multilingual content, and how much content writing you need. Domain and hosting are separate yearly costs.</p><h2>How to avoid wasting money</h2><p>Start with the pages that bring customers: home, services, about and contact. Add blog and extra features after launch when you see real enquiries coming in.</p><h2>Conclusion</h2><p>Ask for a written list of what is included before paying any advance. If you want, message me on WhatsApp and I will give you a clear estimate for your exact need.</p>',
            ],
            [
                'title' => 'WordPress vs Custom Laravel: Which One Does Your Business Need?',
                'category' => 'Web Development',
                'excerpt' => 'WordPress is perfect for most business websites and shops. Laravel is for custom software. Here is how to choose without overpaying.',
                'focus_keyword' => 'wordpress vs laravel',
                'tags' => ['wordpress', 'laravel', 'custom software'],
                'body' => '<h2>Choose WordPress when</h2><p>You need a business website, blog or online shop, you want to update content yourself, and you want to launch quickly at a lower cost.</p><h2>Choose Laravel when</h2><p>Your work runs on a custom process — student management, POS, inventory, booking with special rules — and no ready plugin fits your workflow.</p><h2>The expensive mistake</h2><p>Building custom software for a simple website, or forcing WordPress plugins to run a complex business system. Both waste money.</p><h2>Conclusion</h2><p>Tell me your workflow in simple words and I will honestly tell you which option fits, even if it is the cheaper one.</p>',
            ],
            [
                'title' => 'SEO Basics for Small Businesses: Get Found on Google Without Ads',
                'category' => 'SEO',
                'excerpt' => 'Keyword research, on-page SEO, local SEO and white-hat backlinks explained in simple language for shop and service owners.',
                'focus_keyword' => 'seo for small business',
                'tags' => ['seo', 'backlinks', 'local seo', 'google'],
                'body' => '<h2>SEO is three jobs</h2><p>Technical SEO makes your site fast and crawlable. On-page SEO matches each page to what customers search. Off-page SEO (backlinks) builds trust from other websites.</p><h2>Start local</h2><p>For a shop or service in one area, a complete Google Business Profile plus location pages usually bring the first real calls.</p><h2>Backlinks: white-hat only</h2><p>Buy cheap spam links and Google can punish your site. Real guest posts, directories and mentions take longer but keep you safe.</p><h2>No honest person guarantees ranking</h2><p>Anyone promising "number 1 in 7 days" is selling risk. Good SEO shows monthly work and gradual growth.</p>',
            ],
        ];
        foreach ($posts as $i => $p) {
            BlogPost::updateOrCreate(['slug' => Str::slug($p['title'])], $p + [
                'image' => ['images/blog/seo-guide.svg','images/blog/wordpress-tips.svg','images/blog/logo-design.svg'][$i] ?? 'images/blog/seo-guide.svg',
                'meta_title' => $p['title'] . ' | Md Sagor Hossain',
                'meta_description' => $p['excerpt'],
                'is_published' => true,
                'published_at' => now()->subDays(7 * ($i + 1)),
            ]);
        }
    }

    private function testimonials(): void
    {
        // Sample placeholders ONLY: inactive (hidden) until replaced with real client reviews.
        $samples = [
            ['Sample Client A', 'Shop Owner', 'Example Store', 'Sample testimonial placeholder. Replace with a real client review from the admin panel before activating.'],
            ['Sample Client B', 'Institute Director', 'Example Institute', 'Sample testimonial placeholder. Real reviews build trust; never publish invented ones as real.'],
            ['Sample Client C', 'Business Owner', 'Example Company', 'Sample testimonial placeholder. Ask happy clients for a short review and add it here.'],
        ];
        foreach ($samples as [$name, $role, $company, $quote]) {
            Testimonial::updateOrCreate(['name' => $name], [
                'role' => $role, 'company' => $company, 'quote' => $quote,
                'rating' => 5, 'is_sample' => true, 'is_active' => false,
            ]);
        }
    }

    private function faqs(): void
    {
        $faqs = [
            ['How much does a website cost?', 'Starting prices: landing page ৳8,000, business website ৳15,000, WooCommerce store ৳25,000, custom Laravel software from ৳50,000. Final price depends on pages and features — use the quote calculator or message me for an exact estimate.'],
            ['How long will my project take?', 'A landing page usually takes 3–5 days, a business website 7–14 days, an online shop 2–3 weeks, and custom software depends on scope. I confirm a timeline in writing before starting.'],
            ['Do I need to pay in advance?', 'Yes, work starts with an advance (usually 50%), and the rest is paid at delivery. This protects both sides. Payment methods are agreed before starting.'],
            ['Can I update the website myself?', 'Yes. WordPress sites come with a simple admin panel and I give you a training session. For custom software, you get role-based panels designed for your team.'],
            ['Do you provide SEO and backlinks?', 'Yes — technical, on-page, local and e-commerce SEO, keyword research and white-hat backlink building with monthly reporting. I never guarantee a specific ranking, because no honest SEO can.'],
            ['What support do I get after launch?', 'Bug fixes for delivered work are covered for an agreed period, and monthly maintenance packages (updates, backups, security, small changes) start at ৳3,000/month.'],
        ];
        foreach ($faqs as $i => [$q, $a]) {
            Faq::updateOrCreate(['question' => $q], ['answer' => $a, 'sort' => $i + 1, 'is_active' => true]);
        }
    }

    private function chatbot(): void
    {
        $answers = [
            ['price,cost,dam,koto,charge,rate', 'Starting prices: landing page ৳8,000, business website ৳15,000, online shop ৳25,000, custom software from ৳50,000, logo ৳3,000. Tell me what you need, or use the quote calculator on this page for an instant estimate.'],
            ['logo,brand,branding', 'Logo design starts at ৳3,000 with 3 concepts and vector source files. Full brand identity (logo + colors + fonts + social kit) starts at ৳8,000.'],
            ['seo,google ranking,rank', 'I do technical, on-page, local and e-commerce SEO with keyword research and monthly reporting. SEO packages start at ৳10,000. No fake ranking guarantees — only honest white-hat work.'],
            ['backlink,backlinks,link building', 'Yes, I build white-hat backlinks (guest posts, quality directories, mentions). Spam links can get your site punished, so I never use them.'],
            ['wordpress,woocommerce,shop,ecommerce,e-commerce', 'WordPress business websites start at ৳15,000 and WooCommerce online shops at ৳25,000, including setup guidance for bKash/card payments and delivery.'],
            ['time,long,delivery,deadline,kobe', 'Typical timelines: landing page 3–5 days, business website 7–14 days, online shop 2–3 weeks. Custom software depends on scope — I confirm the timeline before starting.'],
            ['payment,advance,pay,bkash', 'Work starts with an advance (usually 50%) and the rest at delivery. Payment method is agreed before starting — message me on WhatsApp +8801704907407 to discuss.'],
            ['contact,whatsapp,phone,email,call', 'You can reach me on WhatsApp +8801704907407 or email sagorking909@gmail.com. I usually reply the same day.'],
            ['portfolio,work,example,sample,project', 'You can see my work on the Work page of this site. Concept projects are clearly marked "Concept"; NIIMS institute software is a real project.'],
            ['hello,hi,assalamu,salam,hey', 'Assalamu alaikum! I am Sagor\'s assistant. Ask me about prices, services, SEO, logo design or timelines — or message Sagor directly on WhatsApp +8801704907407.'],
        ];
        foreach ($answers as $i => [$keyword, $answer]) {
            ChatbotAnswer::updateOrCreate(['keyword' => $keyword], [
                'answer' => $answer, 'sort' => $i + 1, 'is_active' => true,
            ]);
        }
    }
}
