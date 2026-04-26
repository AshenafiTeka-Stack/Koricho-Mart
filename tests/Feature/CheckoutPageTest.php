<?php

use App\Models\Customer;
use App\Models\Address;
use App\Models\Cart;
use Livewire\Livewire;

it('validates address selection when using existing address', function () {
    // Create a customer with saved addresses
    $customer = Customer::factory()->create();
    $address = Address::factory()->create([
        'customer_id' => $customer->id,
        'is_default' => true
    ]);

    // Create a cart session
    session([
        'cart' => [
            [
                'product_id' => 1,
                'variant_id' => null,
                'name' => 'Test Product',
                'price' => 10.00,
                'quantity' => 1,
                'image' => null,
                'variant_name' => null
            ]
        ]
    ]);

    $component = Livewire::actingAs($customer, 'customer')
        ->test(\App\Livewire\CheckoutPage::class);

    // User has addresses and wants to use existing address but hasn't selected one
    $component->set('useExistingAddress', true);
    $component->set('selectedAddressId', null);

    // Try to proceed to next step
    $component->call('nextStep');

    // Should stay on step 1 and show error
    $component->assertSet('step', 1);
    $component->assertHasErrors(['selectedAddressId']);
    $component->assertSee('Please select an address');
});

it('validates new address form when no saved addresses', function () {
    // Create a customer with NO saved addresses
    $customer = Customer::factory()->create();

    // Create a cart session
    session([
        'cart' => [
            [
                'product_id' => 1,
                'variant_id' => null,
                'name' => 'Test Product',
                'price' => 10.00,
                'quantity' => 1,
                'image' => null,
                'variant_name' => null
            ]
        ]
    ]);

    $component = Livewire::actingAs($customer, 'customer')
        ->test(\App\Livewire\CheckoutPage::class);

    // User has no addresses, so must enter new address
    $component->set('useExistingAddress', false);
    $component->set('full_name', '');
    $component->set('phone', '');
    $component->set('address_line_1', '');
    $component->set('city', '');
    $component->set('postal_code', '');
    $component->set('country', 'US');

    // Try to proceed to next step
    $component->call('nextStep');

    // Should stay on step 1 and show validation errors
    $component->assertSet('step', 1);
    $component->assertHasErrors([
        'full_name',
        'phone',
        'address_line_1',
        'city',
        'postal_code'
    ]);
});

it('allows proceeding when address is properly selected', function () {
    // Create a customer with saved addresses
    $customer = Customer::factory()->create();
    $address = Address::factory()->create([
        'customer_id' => $customer->id,
        'is_default' => true
    ]);

    // Create a cart session
    session([
        'cart' => [
            [
                'product_id' => 1,
                'variant_id' => null,
                'name' => 'Test Product',
                'price' => 10.00,
                'quantity' => 1,
                'image' => null,
                'variant_name' => null
            ]
        ]
    ]);

    $component = Livewire::actingAs($customer, 'customer')
        ->test(\App\Livewire\CheckoutPage::class);

    // User has addresses and selects one
    $component->set('useExistingAddress', true);
    $component->set('selectedAddressId', $address->id);

    // Try to proceed to next step
    $component->call('nextStep');

    // Should proceed to step 2
    $component->assertSet('step', 2);
    $component->assertDontSee('Please select an address');
});
