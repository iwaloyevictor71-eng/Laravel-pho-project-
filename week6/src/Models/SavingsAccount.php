
<?php

class SavingsAccount extends Account
{
    private float $interestRate = 0.05;

    public function calculateInterest(): float
    {
        return $this->getBalance() * $this->interestRate;
    }

    public function addInterest(): void
    {
        $this->deposit($this->calculateInterest());
    }
}

