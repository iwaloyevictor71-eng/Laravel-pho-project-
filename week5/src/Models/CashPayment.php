<?php

namespace App\Models;

class CashPayment extends Payment
{
    public function pay(float $amount): string
    {
        return "Paid ₦" . number_format($amount, 2) . " in cash.";
    }
}
