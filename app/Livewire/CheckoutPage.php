<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Address;
use App\Services\CartService;
use Illuminate\Support\Str;

class CheckoutPage extends Component
{
    // Customer Contact
    public $customerName = '';
    public $customerEmail = '';
    public $customerPhone = '';
    public $customerNotes = '';

    // Delivery
    public $deliveryMethod = 'pickup_rockdale'; // pickup_rockdale, pickup_riverwood, courier_standard, courier_express
    public $shippingAmount = 0.00;

    // Address (if courier selected)
    public $line1 = '';
    public $line2 = '';
    public $suburb = '';
    public $state = 'NSW';
    public $postcode = '';

    // Payment
    public $paymentMethod = 'stripe_test'; // stripe_test, direct_deposit

    protected function rules()
    {
        $rules = [
            'customerName' => 'required|min:2',
            'customerEmail' => 'required|email',
            'customerPhone' => 'required|min:8',
            'deliveryMethod' => 'required',
        ];

        if (in_array($this->deliveryMethod, ['courier_standard', 'courier_express'])) {
            $rules['line1'] = 'required';
            $rules['suburb'] = 'required';
            $rules['state'] = 'required';
            $rules['postcode'] = 'required|digits:4';
        }

        return $rules;
    }

    public function mount(CartService $cartService)
    {
        if ($cartService->count() === 0) {
            return redirect()->to('/cart');
        }
    }

    public function updatedDeliveryMethod($value)
    {
        if ($value === 'courier_standard') {
            $this->shippingAmount = 15.00;
        } elseif ($value === 'courier_express') {
            $this->shippingAmount = 25.00;
        } else {
            $this->shippingAmount = 0.00;
        }
    }

    public function placeOrder(CartService $cartService)
    {
        $this->validate();

        $items = $cartService->getItems();
        if (empty($items)) {
            return redirect()->to('/cart');
        }

        $subtotal = $cartService->getTotal();
        $shipping = (float) $this->shippingAmount;
        $grandTotal = $subtotal + $shipping;
        $gstAmount = round($grandTotal / 11, 2);

        $shippingAddressId = null;
        if (in_array($this->deliveryMethod, ['courier_standard', 'courier_express'])) {
            $addr = Address::create([
                'line1' => $this->line1,
                'line2' => $this->line2,
                'suburb' => $this->suburb,
                'state' => $this->state,
                'postcode' => $this->postcode,
            ]);
            $shippingAddressId = $addr->id;
        }

        $orderNumber = 'HSC-' . date('Ymd') . '-' . strtoupper(Str::random(4));

        $order = Order::create([
            'order_number' => $orderNumber,
            'customer_name' => $this->customerName,
            'customer_email' => $this->customerEmail,
            'customer_phone' => $this->customerPhone,
            'status' => 'confirmed',
            'subtotal' => $subtotal,
            'gst' => $gstAmount,
            'shipping_amount' => $shipping,
            'total' => $grandTotal,
            'shipping_address_id' => $shippingAddressId,
            'delivery_method' => $this->deliveryMethod,
            'payment_status' => 'paid_stripe_test',
            'stripe_payment_id' => 'ch_test_' . Str::random(16),
            'customer_notes' => $this->customerNotes,
        ]);

        foreach ($items as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_variant_id' => $item['variant_id'] ?? null,
                'product_name' => $item['product_name'],
                'variant_name' => $item['variant_name'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['price'],
                'artwork_file_path' => $item['artwork_path'] ?? null,
                'options_summary' => json_encode($item['attributes'] ?? []),
            ]);
        }

        $cartService->clear();
        $this->dispatch('cartUpdated');

        return redirect()->to('/order-confirmation/' . $order->order_number);
    }

    public function render(CartService $cartService)
    {
        $items = $cartService->getItems();
        $subtotal = $cartService->getTotal();
        $shipping = (float) $this->shippingAmount;
        $grandTotal = $subtotal + $shipping;
        $gst = round($grandTotal / 11, 2);

        return view('livewire.checkout-page', [
            'items' => $items,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'grandTotal' => $grandTotal,
            'gst' => $gst,
        ])->layout('components.layouts.app', [
            'metaTitle' => 'Secure Checkout | HS Creations Sydney',
            'metaDescription' => 'Complete your print order with secure Australian Stripe payment. Fast pickup from Rockdale or Riverwood workshops, or courier delivery.',
        ]);
    }
}
