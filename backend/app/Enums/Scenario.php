<?php

namespace App\Enums;

enum Scenario: string
{
    case Received = 'received';
    case Matching = 'matching';
    case Review = 'review';
    case Completed = 'completed';

    public function showsOffers(): bool
    {
        return $this !== self::Received;
    }
}
