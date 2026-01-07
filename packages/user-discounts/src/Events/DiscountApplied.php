<?php

namespace Kinjal\UserDiscounts\Events;

use App\Models\User;

class DiscountApplied
{
    public function __construct(
        public User $user,
        public float $amount
    ) {}
}
