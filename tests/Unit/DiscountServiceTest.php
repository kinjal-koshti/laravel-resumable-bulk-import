<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Kinjal\UserDiscounts\Models\Discount;
use Kinjal\UserDiscounts\Services\DiscountService;

class DiscountServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_discount_is_applied_with_cap()
    {
        $user = User::create([
        'name' => 'Test User',
        'email' => 'user@test.com'
    ]);

    $discount = Discount::create([
        'name' => 'Test Discount',
        'percentage' => 60,
        'active' => true
    ]);

    $service = new DiscountService();
    $service->assign($user, $discount);

    $amount = $service->apply($user, 1000);

    $this->assertEquals(500, $amount);
    }
}
