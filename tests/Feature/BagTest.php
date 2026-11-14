<?php

namespace Tests\Feature;

use App\Enums\QuoteInquiryStatus;
use App\Models\QuoteCartItem;
use App\Models\QuoteInquiry;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class BagTest extends TestCase
{
    private function customer(): User
    {
        return User::create([
            'name' => 'Asha Rai',
            'email' => 'asha@example.com',
            'phone' => '9800000000',
            'address' => 'Kathmandu',
            'profile_completed_at' => now(),
        ]);
    }

    private function plant(int $nurseryId, string $name, float $price): int
    {
        return DB::table('plants')->insertGetId([
            'nursery_id' => $nurseryId, 'name' => $name, 'selling_price' => $price,
            'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    public function test_adding_same_plant_twice_increments_quantity(): void
    {
        $user = $this->customer();
        DB::table('nurseries')->insert(['id' => 1, 'user_id' => 9, 'name' => 'Green']);
        $plant = $this->plant(1, 'Monstera', 500);

        $this->actingAs($user)->post('/bag/items', ['plant_id' => $plant, 'quantity' => 2])->assertRedirect();
        $this->actingAs($user)->post('/bag/items', ['plant_id' => $plant, 'quantity' => 3])->assertRedirect();

        $this->assertSame(1, QuoteCartItem::count());
        $this->assertSame(5, QuoteCartItem::first()->quantity);
    }

    public function test_send_snapshots_customer_and_plant_details(): void
    {
        $user = $this->customer();
        DB::table('nurseries')->insert([['id' => 1, 'user_id' => 9, 'name' => 'Green'], ['id' => 2, 'user_id' => 8, 'name' => 'Leafy']]);
        $a = $this->plant(1, 'Monstera', 500);
        $b = $this->plant(2, 'Fern', 150);

        $this->actingAs($user);
        $this->post('/bag/items', ['plant_id' => $a, 'quantity' => 2]);
        $this->post('/bag/items', ['plant_id' => $b, 'quantity' => 1]);
        $this->post('/bag/send')->assertOk();

        $this->assertSame(2, QuoteInquiry::count());
        $inquiry = QuoteInquiry::where('nursery_id', 1)->first();
        $this->assertSame(QuoteInquiryStatus::Pending, $inquiry->status);
        $this->assertSame('Asha Rai', $inquiry->customer_name);
        $this->assertSame('9800000000', $inquiry->customer_phone);
        $this->assertSame('asha@example.com', $inquiry->customer_email);
        $this->assertSame('Kathmandu', $inquiry->customer_address);
        $this->assertSame('Monstera', $inquiry->items->first()->plant_name);
        $this->assertSame(0, QuoteCartItem::count());
    }
}
