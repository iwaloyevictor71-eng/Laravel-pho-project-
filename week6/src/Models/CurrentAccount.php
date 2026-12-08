
<?php

class CurrentAccount extends Account
{
    private float $overdraftLimit;

    public function __construct(
        string $accountNumber,
        string $accountHolder,
        float $balance,
        float $overdraftLimit
    ) {
        parent::__construct(
            $accountNumber,
            $accountHolder,
            $balance
        );

        $this->overdraftLimit = $overdraftLimit;
    }

    public function withdraw(float $amount): bool
    {
        if (
            $amount <= 0 ||
            $amount > ($this->getBalance() + $this->overdraftLimit)
        ) {
            return false;
        }

        return $this->withdrawWithOverdraft($amount);
    }

    private function withdrawWithOverdraft(float $amount): bool
    {
        // We'll implement the balance adjustment next.
        return false;
    }
}

