<?php

namespace Tests\Feature;

use App\Enums\QuoteInquiryStatus as S;
use App\Models\QuoteInquiry;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class InquiryCancellationTest extends TestCase
{
    private function customer(string $email = 'asha@example.com'): User
    {
        return User::create(['name' => 'Asha Rai', 'email' => $email, 'phone' => '9800000000', 'address' => 'Kathmandu', 'profile_completed_at' => now()]);
    }

    private function inquiry(User $user, array $attrs = [], array $items = [['Monstera', 2, 500]]): QuoteInquiry
    {
        DB::table('nurseries')->insertOrIgnore(['id' => 1, 'user_id' => 9, 'name' => 'Green Leaf']);

        $inquiry = new QuoteInquiry;
        $inquiry->forceFill(array_merge(['user_id' => $user->id, 'nursery_id' => 1, 'status' => S::Pending, 'customer_name' => $user->name], $attrs))->save();
        foreach ($items as $n => [$name, $qty, $price]) {
            $inquiry->items()->create(['plant_id' => 7000 + $n, 'plant_name' => $name, 'quantity' => $qty, 'price_at_send' => $price]);
        }

        return $inquiry->fresh();
    }

    private function request(User $user, QuoteInquiry $i)
    {
        return $this->actingAs($user)->post("/inquiries/{$i->id}/cancellation-request");
    }

    public function test_valid_request_sets_only_cancel_requested_at_and_updated_at(): void
    {
        foreach ([S::Pending, S::Contacted] as $status) {
            $user = $this->customer("u{$status->value}@example.com");
            $i = $this->inquiry($user, ['status' => $status, 'contacted_at' => $status === S::Contacted ? now()->subHour() : null]);
            $before = $i->getAttributes();

            $this->request($user, $i)->assertRedirect('/inquiries')->assertSessionHas('status');

            $after = $i->fresh()->getAttributes();
            $this->assertNotNull($i->fresh()->cancel_requested_at);
            $this->assertSame($status, $i->fresh()->status);
            $unchanged = fn ($a) => collect($a)->except(['cancel_requested_at', 'updated_at'])->all();
            $this->assertSame($unchanged($before), $unchanged($after));
        }
    }

    public function test_repeat_request_is_blocked_while_one_is_pending(): void
    {
        $user = $this->customer();
        $i = $this->inquiry($user, ['cancel_requested_at' => now()->subMinutes(5)]);
        $firstAt = $i->cancel_requested_at->toDateTimeString();

        $this->request($user, $i)->assertRedirect('/inquiries')->assertSessionHas('error');

        $this->assertSame($firstAt, $i->fresh()->cancel_requested_at->toDateTimeString());
    }

    public function test_request_is_blocked_once_canceled(): void
    {
        $user = $this->customer();
        $i = $this->inquiry($user, ['status' => S::Canceled, 'canceled_at' => now()]);

        $this->request($user, $i)->assertSessionHas('error');

        $this->assertNull($i->fresh()->cancel_requested_at);
        $this->assertSame(S::Canceled, $i->fresh()->status);
    }

    public function test_another_customers_inquiry_is_404_and_untouched(): void
    {
        $owner = $this->customer('owner@example.com');
        $other = $this->customer('other@example.com');
        $i = $this->inquiry($owner);

        $this->request($other, $i)->assertNotFound();

        $this->assertNull($i->fresh()->cancel_requested_at);
        $this->assertEquals($i->getAttributes(), $i->fresh()->getAttributes());
    }

    public function test_unknown_inquiry_is_404_and_guests_are_redirected(): void
    {
        $user = $this->customer();
        $this->actingAs($user)->post('/inquiries/9999/cancellation-request')->assertNotFound();

        auth()->logout();
        $this->post('/inquiries/1/cancellation-request')->assertRedirect();
    }

    public function test_customer_can_request_again_after_seller_declines(): void
    {
        $user = $this->customer();
        $i = $this->inquiry($user, ['cancel_requested_at' => now()]);

        // Seller app declines: clears the field, status unchanged.
        $i->forceFill(['cancel_requested_at' => null])->save();

        $this->request($user, $i)->assertSessionHas('status');
        $this->assertNotNull($i->fresh()->cancel_requested_at);
    }

    public function test_buyer_never_changes_status_even_if_it_posts_extra_fields(): void
    {
        $user = $this->customer();
        $i = $this->inquiry($user);

        $this->actingAs($user)->post("/inquiries/{$i->id}/cancellation-request", ['status' => 'canceled', 'canceled_at' => now()->toDateTimeString()]);

        $this->assertSame(S::Pending, $i->fresh()->status);
        $this->assertNull($i->fresh()->canceled_at);
    }

    public function test_button_and_text_match_each_state(): void
    {
        $user = $this->customer();
        $get = fn () => $this->actingAs($user)->get('/inquiries');

        $i = $this->inquiry($user);
        $get()->assertOk()->assertSee('data-cancel-trigger', false)->assertDontSee('waiting for the nursery');

        $i->forceFill(['cancel_requested_at' => now()])->save();
        $get()->assertSee('Cancellation requested, waiting for the nursery')->assertDontSee('data-cancel-trigger', false)->assertDontSee('cancel-modal', false);

        $i->forceFill(['cancel_requested_at' => null])->save();
        $get()->assertSee('data-cancel-trigger', false);

        $i->forceFill(['status' => S::Contacted])->save();
        $get()->assertSee('data-cancel-trigger', false);

        $i->forceFill(['status' => S::Canceled, 'cancel_requested_at' => now()])->save();
        $get()->assertDontSee('data-cancel-trigger', false)->assertDontSee('waiting for the nursery');
    }

    public function test_list_shows_badge_colours_total_and_deleted_plant_name(): void
    {
        $user = $this->customer();
        $this->inquiry($user, [], [['Vanished Orchid', 3, 100], ['Fern', 1, 250]]); // plant ids 7000/7001 don't exist

        $this->actingAs($user)->get('/inquiries')->assertOk()
            ->assertSee('Vanished Orchid')->assertSee('Fern')
            ->assertSee('NPR 550.00')   // indicative total
            ->assertSee('NPR 300.00')   // line total 3 × 100
            ->assertSee('#C2410C', false); // pending = orange
    }

    public function test_deleted_nursery_does_not_crash_the_list(): void
    {
        $user = $this->customer();
        $i = $this->inquiry($user);
        DB::table('nurseries')->delete();

        $this->actingAs($user)->get('/inquiries')->assertOk()->assertSee('Nursery no longer listed');
    }
}
