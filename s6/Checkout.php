<?php

namespace Fx\S6;

class Checkout
{
    public function pay(): bool
    {
        return Pricing::refund(31, 'web');
    }
}
