<?php

namespace Tests\Feature\Mvp;

use App\Actions\Auth\UpdateCustomerProfile;
use App\Actions\Import\ImportCatalog;
use App\Actions\Support\CreateTicket;
use App\Actions\Support\ReplyToTicket;
use App\Actions\Support\UpdateTicketStatus;
use App\Actions\Support\UpdateUser;
use App\Enums\UserRole;
use App\Models\Category;
use App\Models\ImportBatch;
use App\Models\Product;
use App\Models\Ticket;
use App\Models\User;
use App\Policies\TicketPolicy;
use App\Queries\Admin\GetAdminUsers;
use App\Queries\Admin\GetImportBatches;
use App\Queries\Admin\GetTickets;
use App\Queries\Customer\GetCustomerTickets;
use App\Queries\Customer\ProfileCompletion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class TicketImportProfileUserTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_creates_ticket_only_owner_and_staff_can_view_it(): void
    {
        $customer = User::factory()->create();
        $other = User::factory()->create();
        $staff = User::factory()->create(['role' => UserRole::Owner]);

        $ticket = app(CreateTicket::class)([
            'subject' => 'مشکل در سفارش',
            'body' => 'لطفاً بررسی کنید.',
        ], $customer);

        $this->assertSame(Ticket::STATUS_OPEN, $ticket->status);
        $this->assertSame($customer->id, $ticket->user_id);
        $this->assertCount(1, $ticket->messages);
        $this->assertSame($customer->name, $ticket->messages->first()->sender_name);

        $policy = new TicketPolicy;
        $this->assertTrue($policy->view($customer, $ticket));
        $this->assertFalse($policy->view($other, $ticket));
        $this->assertTrue($policy->view($staff, $ticket));
        $this->assertTrue($policy->reply($customer, $ticket));
        $this->assertFalse($policy->reply($other, $ticket));
        $this->assertTrue($policy->update($staff, $ticket));
        $this->assertFalse($policy->update($customer, $ticket));

        $this->assertTrue(app(GetCustomerTickets::class)($customer)->contains($ticket));
        $this->assertFalse(app(GetCustomerTickets::class)($other)->contains($ticket));
        $this->assertTrue(app(GetTickets::class)()->contains($ticket));
        $this->assertSame($ticket->id, app(GetCustomerTickets::class)->findForUser($ticket->id, $customer)->id);
        $this->assertSame($customer->name, app(GetTickets::class)()->first()->user->name);
    }

    public function test_replies_and_status_changes_move_ticket_through_expected_states(): void
    {
        $customer = User::factory()->create();
        $staff = User::factory()->create(['role' => UserRole::Admin]);

        $ticket = app(CreateTicket::class)([
            'subject' => 'پرسش',
            'body' => 'پیام نخست',
        ], $customer);

        app(ReplyToTicket::class)(['body' => 'پاسخ پشتیبانی'], $ticket, $staff);
        $this->assertSame(Ticket::STATUS_ANSWERED, $ticket->fresh()->status);
        $this->assertCount(2, $ticket->fresh()->messages);
        $this->assertSame($staff->name, $ticket->fresh()->messages->last()->sender_name);

        app(ReplyToTicket::class)(['body' => 'پیام مجدد مشتری'], $ticket, $customer);
        $this->assertSame(Ticket::STATUS_OPEN, $ticket->fresh()->status);

        app(UpdateTicketStatus::class)(['status' => Ticket::STATUS_CLOSED], $ticket);
        $this->assertSame(Ticket::STATUS_CLOSED, $ticket->fresh()->status);

        $filtered = app(GetTickets::class)(Ticket::STATUS_CLOSED);
        $this->assertTrue($filtered->contains($ticket));
        $this->assertFalse(app(GetTickets::class)(Ticket::STATUS_OPEN)->contains($ticket));
    }

    public function test_import_catalog_validates_records_batch_and_imports_inline(): void
    {
        $categories = [
            ['id' => 1, 'parent_id' => null, 'title' => 'ابزار', 'slug' => 'abzar'],
            ['id' => 2, 'parent_id' => 1, 'title' => 'دریل', 'slug' => 'derril'],
        ];
        $inventory = [
            [
                'row' => 1,
                'name' => 'دریل صنعتی',
                'slug' => 'دریل-صنعتی',
                'sku' => 'IMP-1',
                'category_id' => 2,
                'sell_price' => 1200000,
                'buy_price' => 900000,
                'quantity' => 7,
            ],
        ];

        $batch = app(ImportCatalog::class)(
            UploadedFile::fake()->createWithContent('categories.json', json_encode($categories)),
            UploadedFile::fake()->createWithContent('inventory.json', json_encode($inventory))
        );

        $this->assertSame(ImportBatch::STATUS_COMPLETED, $batch->status);
        $this->assertSame('categories.json', $batch->categories_file);
        $this->assertSame('inventory.json', $batch->inventory_file);
        $this->assertSame(2, $batch->categories_count);
        $this->assertSame(1, $batch->products_count);
        $this->assertSame('دریل صنعتی', $batch->preview['sample_products'][0]);

        $this->assertSame(2, Category::count());
        $this->assertSame(1, Product::count());
        $parent = Category::where('slug', 'abzar')->firstOrFail();
        $child = Category::where('slug', 'derril')->firstOrFail();
        $this->assertSame($parent->id, $child->parent_id);

        $product = Product::firstOrFail();
        $this->assertSame($child->id, $product->categories()->firstOrFail()->id);
        $this->assertSame(7, $product->inventory->quantity_on_hand);
        $this->assertSame(900000, $product->inventory->base_cost_rial);
        $this->assertTrue(app(GetImportBatches::class)()->contains($batch));
    }

    public function test_invalid_json_is_rejected_before_a_batch_is_committed(): void
    {
        try {
            app(ImportCatalog::class)(
                UploadedFile::fake()->createWithContent('categories.json', '{not-json'),
                UploadedFile::fake()->createWithContent('inventory.json', '[]')
            );
            $this->fail('Invalid JSON should not be imported.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('categories', $exception->errors());
        }

        $this->assertSame(0, ImportBatch::count());
        $this->assertSame(0, Category::count());
    }

    public function test_profile_update_completes_profile_for_checkout(): void
    {
        $user = User::factory()->create();
        $completion = new ProfileCompletion;

        $this->assertFalse($completion->isComplete($user));

        app(UpdateCustomerProfile::class)([
            'name' => 'علی محمدی',
            'phone' => '09123456789',
        ], $user);

        $user->refresh();
        $this->assertSame('علی محمدی', $user->name);
        $this->assertSame('09123456789', $user->customerProfile->phone);
        $this->assertTrue($completion->isComplete($user));
    }

    public function test_admin_user_roles_are_updated_and_last_active_owner_is_protected(): void
    {
        $owner = User::factory()->create(['role' => UserRole::Owner]);
        $customer = User::factory()->create();

        app(UpdateUser::class)([
            'role' => UserRole::Admin->value,
            'is_active' => true,
        ], $customer, $owner);

        $this->assertSame(UserRole::Admin, $customer->fresh()->role);
        $this->assertTrue($customer->fresh()->is_active);
        $this->assertSame('مدیر', $customer->fresh()->role->label());

        $users = app(GetAdminUsers::class)();
        $this->assertTrue($users->contains($customer));
        $this->assertTrue($users->contains($owner));

        try {
            app(UpdateUser::class)([
                'role' => UserRole::Customer->value,
                'is_active' => true,
            ], $owner, $owner);
            $this->fail('The last active owner must be protected.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('role', $exception->errors());
        }

        $this->assertSame(UserRole::Owner, $owner->fresh()->role);
        $this->assertTrue($owner->fresh()->is_active);
    }
}
