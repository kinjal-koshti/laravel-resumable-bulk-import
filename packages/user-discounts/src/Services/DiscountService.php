<?php

namespace Kinjal\UserDiscounts\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Kinjal\UserDiscounts\Models\Discount;
use Kinjal\UserDiscounts\Models\UserDiscount;
use Kinjal\UserDiscounts\Models\DiscountAudit;
use Kinjal\UserDiscounts\Events\{
    DiscountAssigned,
    DiscountRevoked,
    DiscountApplied
};

class DiscountService
{
    public function assign(User $user, Discount $discount): void
    {
        UserDiscount::firstOrCreate([
            'user_id' => $user->id,
            'discount_id' => $discount->id
        ]);

        DiscountAudit::create([
            'user_id' => $user->id,
            'discount_id' => $discount->id,
            'action' => 'assigned'
        ]);

        event(new DiscountAssigned($user, $discount));
    }

    public function revoke(User $user, Discount $discount): void
    {
        UserDiscount::where([
            'user_id' => $user->id,
            'discount_id' => $discount->id
        ])->delete();

        DiscountAudit::create([
            'user_id' => $user->id,
            'discount_id' => $discount->id,
            'action' => 'revoked'
        ]);

        event(new DiscountRevoked($user, $discount));
    }

    public function eligibleFor(User $user, Discount $discount): bool
    {
        if (!$discount->active) return false;
        if ($discount->expires_at && now()->gt($discount->expires_at)) return false;

        $userDiscount = UserDiscount::where([
            'user_id' => $user->id,
            'discount_id' => $discount->id
        ])->first();

        if (!$userDiscount) return false;

        if ($discount->usage_limit !== null &&
            $userDiscount->used_count >= $discount->usage_limit) {
            return false;
        }

        return true;
    }

    public function apply(User $user, float $amount): float
    {
        return DB::transaction(function () use ($user, $amount) {

            $discounts = Discount::query()
                ->where('active', true)
                ->where(function ($q) {
                    $q->whereNull('expires_at')
                      ->orWhere('expires_at', '>', now());
                })
                ->whereIn('id', function ($q) use ($user) {
                    $q->select('discount_id')
                      ->from('user_discounts')
                      ->where('user_id', $user->id);
                })
                ->lockForUpdate()
                ->get();

            $totalPercentage = 0;

            foreach ($discounts as $discount) {
                if ($this->eligibleFor($user, $discount)) {
                    $totalPercentage += $discount->percentage;
                }
            }

            $cap = config('user-discounts.max_percentage_cap');
            $totalPercentage = min($totalPercentage, $cap);

            $discountAmount = round(
                ($amount * $totalPercentage) / 100,
                config('user-discounts.rounding')
            );

            foreach ($discounts as $discount) {
                UserDiscount::where([
                    'user_id' => $user->id,
                    'discount_id' => $discount->id
                ])->increment('used_count');
            }

            DiscountAudit::create([
                'user_id' => $user->id,
                'action' => 'applied',
                'amount' => $discountAmount
            ]);

            event(new DiscountApplied($user, $discountAmount));

            return $discountAmount;
        });
    }
}
