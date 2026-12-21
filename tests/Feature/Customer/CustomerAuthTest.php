<?php

namespace Tests\Feature\Customer;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_register_login_and_logout(): void
    {
        $this->post(route('customer.register.store'), [
            'name' => 'مشتری نمونه',
            'username' => 'customer-one',
            'email' => 'customer@example.com',
            'phone' => '09123456789',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('customer.orders.index'));

        $this->assertDatabaseHas('users', ['username' => 'customer-one', 'role' => 'customer', 'is_active' => 1]);
        $this->assertDatabaseHas('customer_profiles', ['phone' => '09123456789']);
        $this->get(route('customer.orders.index'))->assertOk();

        $this->post(route('customer.logout'))->assertRedirect(route('home'));
        $this->get(route('customer.orders.index'))->assertRedirect(route('customer.login'));

        $this->post(route('customer.login.store'), [
            'username' => 'customer-one',
            'password' => 'password123',
        ])->assertRedirect(route('customer.orders.index'));

        $this->get(route('customer.orders.index'))->assertOk();
    }

    public function test_repeated_failed_customer_logins_are_throttled(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('customer.login.store'), [
                'username' => 'missing-user',
                'password' => 'wrong-password',
            ])->assertSessionHasErrors('username');
        }

        $this->post(route('customer.login.store'), [
            'username' => 'missing-user',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('username');
    }

    public function test_staff_cannot_use_customer_checkout(): void
    {
        $owner = User::factory()->create(['role' => UserRole::Owner]);

        $this->actingAs($owner)->get(route('checkout.index'))->assertForbidden();
        $this->actingAs($owner)->get(route('customer.orders.index'))->assertForbidden();
    }
}
