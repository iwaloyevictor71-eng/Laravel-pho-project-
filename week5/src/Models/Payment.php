<?php

namespace App\Models;

abstract class Payment
{
    abstract public function pay(float $amount): string;
}
