<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\QuoteRequest;
use Livewire\Livewire;
use App\Livewire\QuoteRequestForm;
use Illuminate\Foundation\Testing\RefreshDatabase;

class QuoteRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_navigate_quote_wizard_and_submit(): void
    {
        Livewire::test(QuoteRequestForm::class)
            ->set('serviceType', 'Shopfront Signage & 3D Letters')
            ->call('nextStep')
            ->assertSet('currentStep', 2)
            ->set('description', 'Need 3D illuminated letters for our new cafe in Rockdale.')
            ->set('dimensions', '3000mm x 800mm')
            ->call('nextStep')
            ->assertSet('currentStep', 3)
            ->set('customerName', 'Marcus Test')
            ->set('email', 'marcus@example.com')
            ->set('phone', '0400123456')
            ->set('preferredLocation', 'Rockdale (438 Princes Hwy)')
            ->call('submitQuote')
            ->assertSet('submitted', true);

        $this->assertDatabaseHas('quote_requests', [
            'customer_name' => 'Marcus Test',
            'email' => 'marcus@example.com',
            'phone' => '0400123456',
            'service_type' => 'Shopfront Signage & 3D Letters',
        ]);
    }
}
