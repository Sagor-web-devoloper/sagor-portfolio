<section class="card" aria-label="Instant quote calculator">
    <h2>Instant Quote Calculator</h2>
    <p>Pick a service and the features you need. You will see a starting estimate range right away.</p>

    <label for="qc-service">Service</label>
    <select id="qc-service" class="input" wire:model.live="serviceId">
        <option value="">-- Choose a service --</option>
        @foreach ($services as $service)
            <option value="{{ $service->id }}">{{ $service->title }}</option>
        @endforeach
    </select>
    @error('serviceId') <p role="alert">{{ $message }}</p> @enderror

    <fieldset>
        <legend>Extra features</legend>
        @foreach ($featureOptions as $key => $feature)
            <label class="pill">
                <input type="checkbox" value="{{ $key }}" wire:model.live="selectedFeatures">
                {{ $feature['label'] }}
                (+{{ $currency === 'USD' ? '$' . number_format($feature['usd']) : '৳' . number_format($feature['bdt']) }})
            </label>
        @endforeach
    </fieldset>

    <fieldset>
        <legend>Currency</legend>
        <label class="pill"><input type="radio" value="BDT" wire:model.live="currency"> BDT (৳)</label>
        <label class="pill"><input type="radio" value="USD" wire:model.live="currency"> USD ($)</label>
    </fieldset>

    @if ($estimate['low'] > 0)
        <p aria-live="polite">
            <strong>Estimated range:</strong>
            {{ $estimate['symbol'] }}{{ number_format($estimate['low']) }}
            &ndash; {{ $estimate['symbol'] }}{{ number_format($estimate['high']) }}
            <br><small>Starting estimate only. Final price depends on your exact requirements.</small>
        </p>
    @else
        <p aria-live="polite">Choose a service to see your estimate.</p>
    @endif

    @if ($saved)
        <p role="status">Thanks! Your quote request is saved. I will reply with details soon.</p>
    @else
        <label for="qc-name">Your name</label>
        <input id="qc-name" class="input" type="text" wire:model="name" autocomplete="name">
        @error('name') <p role="alert">{{ $message }}</p> @enderror

        <label for="qc-email">Email</label>
        <input id="qc-email" class="input" type="email" wire:model="email" autocomplete="email">
        @error('email') <p role="alert">{{ $message }}</p> @enderror

        <label for="qc-phone">Phone / WhatsApp (optional)</label>
        <input id="qc-phone" class="input" type="tel" wire:model="phone" autocomplete="tel">

        <button type="button" class="btn" wire:click="save" wire:loading.attr="disabled">
            Send me this quote
        </button>
    @endif
</section>
