<?php
namespace App\Livewire;
use App\Models\Lead;
use App\Models\Service;
use Livewire\Component;

class QuoteCalculator extends Component
{
    public ?int $serviceId = null;
    public array $selectedFeatures = [];
    public string $currency = 'BDT'; // BDT|USD
    public string $name = '';
    public string $email = '';
    public string $phone = '';
    public bool $saved = false;

    /** Optional add-on features with starting prices. */
    public const FEATURES = [
        'ecommerce' => ['label' => 'Online shop / WooCommerce', 'bdt' => 10000, 'usd' => 200],
        'payment_gateway' => ['label' => 'Payment gateway (bKash / card)', 'bdt' => 5000, 'usd' => 100],
        'booking' => ['label' => 'Booking / appointment system', 'bdt' => 6000, 'usd' => 120],
        'multilingual' => ['label' => 'Multilingual (Bangla + English)', 'bdt' => 4000, 'usd' => 80],
        'blog' => ['label' => 'Blog setup', 'bdt' => 2000, 'usd' => 40],
        'live_chat' => ['label' => 'Live chat / WhatsApp chat', 'bdt' => 1500, 'usd' => 30],
        'seo_setup' => ['label' => 'SEO setup (on-page + technical)', 'bdt' => 5000, 'usd' => 100],
        'logo' => ['label' => 'Logo design', 'bdt' => 3000, 'usd' => 50],
    ];

    public function updated(): void { $this->saved = false; }

    public function estimate(): array
    {
        $service = $this->serviceId ? Service::find($this->serviceId) : null;
        $key = $this->currency === 'USD' ? 'usd' : 'bdt';
        $base = $service ? (int) ($this->currency === 'USD' ? $service->price_usd : $service->price_bdt) : 0;
        $addons = 0;
        foreach ($this->selectedFeatures as $feature) {
            $addons += self::FEATURES[$feature][$key] ?? 0;
        }
        $low = $base + $addons;
        return [
            'service' => $service,
            'base' => $base,
            'addons' => $addons,
            'low' => $low,
            'high' => $low > 0 ? (int) round($low * 1.25) : 0,
            'symbol' => $this->currency === 'USD' ? '$' : '৳',
        ];
    }

    public function save(): void
    {
        $this->validate([
            'serviceId' => ['required', 'exists:services,id'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'currency' => ['in:BDT,USD'],
        ]);
        $estimate = $this->estimate();
        Lead::create([
            'type' => 'quote',
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone ?: null,
            'data' => [
                'source' => 'quote_calculator',
                'service' => $estimate['service']?->title,
                'service_id' => $this->serviceId,
                'features' => array_values($this->selectedFeatures),
                'currency' => $this->currency,
                'estimate_low' => $estimate['low'],
                'estimate_high' => $estimate['high'],
            ],
        ]);
        $this->saved = true;
    }

    public function render()
    {
        return view('livewire.quote-calculator', [
            'services' => Service::where('is_active', true)->orderBy('sort')->get(),
            'featureOptions' => self::FEATURES,
            'estimate' => $this->estimate(),
        ]);
    }
}
