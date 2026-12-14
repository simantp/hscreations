<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\QuoteRequest;
use Illuminate\Support\Facades\Log;

class QuoteRequestForm extends Component
{
    use WithFileUploads;

    public $currentStep = 1;
    public $totalSteps = 3;

    // Step 1: Service Selection
    public $serviceType = 'Shop Signage & 3D Letters';

    // Step 2: Details & Dimensions
    public $description = '';
    public $dimensions = '';
    public $needsInstallation = true;
    public $artwork;

    // Step 3: Contact Details
    public $customerName = '';
    public $email = '';
    public $phone = '';
    public $preferredLocation = 'Rockdale (438 Princes Hwy)';
    public $siteSuburb = '';

    // Success state
    public $submitted = false;
    public $quoteReference = '';

    protected $rules = [
        1 => [
            'serviceType' => 'required|string',
        ],
        2 => [
            'description' => 'required|min:10',
            'dimensions' => 'nullable|string',
            'artwork' => 'nullable|file|max:10240', // 10MB max
        ],
        3 => [
            'customerName' => 'required|min:2',
            'email' => 'required|email',
            'phone' => 'required|min:8',
            'preferredLocation' => 'required',
            'siteSuburb' => 'nullable|string',
        ],
    ];

    public function mount()
    {
        if (request()->has('service')) {
            $this->serviceType = request()->get('service');
        }
    }

    public function nextStep()
    {
        $this->validate($this->rules[$this->currentStep]);
        $this->currentStep++;
    }

    public function prevStep()
    {
        $this->currentStep--;
    }

    public function submitQuote()
    {
        $this->validate($this->rules[3]);

        $filePath = null;
        if ($this->artwork) {
            $filePath = $this->artwork->store('artwork_quotes', 'public');
        }

        $fullDescription = $this->description;
        if ($this->needsInstallation) {
            $fullDescription .= " | [Installation Required on-site: " . ($this->siteSuburb ?: 'St George area') . "]";
        }

        $quote = QuoteRequest::create([
            'customer_name' => $this->customerName,
            'email' => $this->email,
            'phone' => $this->phone,
            'service_type' => $this->serviceType,
            'description' => $fullDescription,
            'dimensions' => $this->dimensions,
            'preferred_location' => $this->preferredLocation,
            'file_upload_path' => $filePath,
            'status' => 'new',
        ]);

        $this->quoteReference = 'HSC-Q' . str_pad($quote->id, 5, '0', STR_PAD_LEFT);
        $this->submitted = true;

        Log::info("New quote request submitted: {$this->quoteReference} by {$this->customerName} ({$this->email})");
    }

    public function render()
    {
        return view('livewire.quote-request-form')
            ->layout('components.layouts.app', [
                'metaTitle' => 'Get a Custom Signage Quote | HS Creations Sydney (Rockdale & Riverwood)',
                'metaDescription' => 'Request a custom quote for 3D illuminated shop signs, vehicle wraps, banners and large-format printing. Fast response from our Sydney signwriters.',
            ]);
    }
}
