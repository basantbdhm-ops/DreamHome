<?php

namespace App\Livewire;

use App\Models\SiteVisitLead;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;

class SiteVisitForm extends Component
{
    public string $name = '';
    public string $mobile = '';
    public string $email = '';
    public string $project = '';
    public string $configuration = '';
    public string $visitDate = '';
    public string $visitTime = '';
    public string $message = '';
    public bool $marketingConsent = false;
    public string $website = '';
    public bool $submitted = false;

    public function mount(): void
    {
        $this->visitDate = now()->addDay()->toDateString();
    }

    public function submit(): void
    {
        if ($this->website !== '') {
            return;
        }

        $this->validate([
            'name' => ['nullable', 'string', 'max:120'],
            'mobile' => ['nullable', 'required_without:email', 'regex:/^[6-9][0-9]{9}$/'],
            'email' => ['nullable', 'required_without:mobile', 'email:rfc', 'max:255'],
            'project' => ['required', 'string', 'max:120'],
            'configuration' => ['nullable', 'string', 'max:30'],
            'visitDate' => ['required', 'date', 'after_or_equal:today'],
            'visitTime' => ['required', 'string'],
            'message' => ['nullable', 'string', 'max:1000'],
        ], [
            'mobile.required_without' => 'Enter your mobile number or email address.',
            'mobile.regex' => 'Enter a valid 10-digit Indian mobile number.',
            'email.required_without' => 'Enter your email address or mobile number.',
            'email.email' => 'Enter a valid email address.',
            'project.required' => 'Please select a project.',
            'visitDate.after_or_equal' => 'Choose today or a future date.',
        ]);

        $throttleKey = 'site-visit:' . request()->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $this->addError('visitTime', "Please wait {$seconds} seconds before trying again.");

            return;
        }

        RateLimiter::hit($throttleKey, 60);

        SiteVisitLead::create([
            'name' => trim($this->name) ?: null,
            'mobile' => trim($this->mobile) ?: null,
            'email' => trim($this->email) ? strtolower(trim($this->email)) : null,
            'project' => $this->project,
            'configuration' => $this->configuration ?: null,
            'visit_date' => $this->visitDate,
            'visit_time' => $this->visitTime,
            'message' => trim($this->message) ?: null,
            'marketing_consent' => $this->marketingConsent,
            'source' => 'site_visit',
            'consent_at' => $this->marketingConsent ? now() : null,
            'ip_address' => request()->ip(),
        ]);

        $this->submitted = true;
    }

    public function render()
    {
        return view('livewire.site-visit-form');
    }
}
