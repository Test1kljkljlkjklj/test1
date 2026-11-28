<?php

namespace Fx\S6;

class Pricing
{
    public static function refund(int $days, string $channel): bool
    {
        return $days > 30 && $channel === 'web';
    }
}
