
<?php

class Account
{
    private string $accountNumber;
    private string $accountHolder;
    private float $balance;

    public function __construct(
        string $accountNumber,
        string $accountHolder,
        float $balance
    ) {
        $this->accountNumber = $accountNumber;
        $this->accountHolder = $accountHolder;
        $this->balance = $balance;
    }

    public function getBalance(): float
    {
        return $this->balance;
    }

    public function deposit(float $amount): void
    {
        if ($amount > 0) {
            $this->balance += $amount;
        }
    }

    public function withdraw(float $amount): bool
    {
        if ($amount <= 0 || $amount > $this->balance) {
            return false;
        }
protected function deductBalance(float $amount): void
{
    $this->balance -= $amount;
}
        $this->balance -= $amount;

        return true;
    }
}
    
}
