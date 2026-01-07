<?php

namespace Kinjal\UserDiscounts\Events;

use App\Models\User;
use Kinjal\UserDiscounts\Models\Discount;

class DiscountAssigned
{
    public function __construct(
        public User $user,
        public Discount $discount
    ) {}
}
