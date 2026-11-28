<?php

namespace Fx\S6;

class Pricing
{
    public static function refund(int $days, string $channel, string $currency): bool
    {
        return $days > 30 && $channel === 'web' && $currency === 'EUR';
    }
}
