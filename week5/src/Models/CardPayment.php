<?php

namespace App\Models;

class CardPayment extends Payment
{
    public function pay(float $amount): string
    {
        return "Paid ₦" . number_format($amount, 2) . " by card.";
    }
}
