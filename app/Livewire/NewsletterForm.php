<?php

namespace App\Livewire;

use App\Models\NewsletterSubscription;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;

class NewsletterForm extends Component
{
    public string $email = '';

    public bool $marketingConsent = false;

    public string $website = '';

    public bool $subscribed = false;

    public function subscribe(): void
    {
        if ($this->website !== '') {
            return;
        }

        $this->validate([
            'email' => ['required', 'email:rfc', 'max:255'],
            'marketingConsent' => ['accepted'],
        ], [
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'marketingConsent.accepted' => 'Please provide consent to receive marketing updates.',
        ]);

        $throttleKey = 'newsletter:' . request()->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 3)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $this->addError('email', "Please wait {$seconds} seconds before trying again.");

            return;
        }

        RateLimiter::hit($throttleKey, 60);

        NewsletterSubscription::updateOrCreate(
            ['email' => strtolower(trim($this->email))],
            [
                'marketing_consent_at' => now(),
                'subscribed_at' => now(),
                'source' => 'newsletter',
            ],
        );

        $this->reset('email');
        $this->marketingConsent = false;
        $this->subscribed = true;
    }

    public function render()
    {
        return view('livewire.newsletter-form');
    }
}
