
<?php

namespace App\Models;

class Expense
{
    public const CURRENCY = "NGN";

    public function __construct(
        private ?int $id,
        private string $name,
        private float $amount,
        private string $category
    ) {
    }

    public static function formatAmount(float $amount): string
    {
        return "₦" . number_format($amount, 2);
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getAmount(): float
    {
        return $this->amount;
    }

    public function getCategory(): string
    {
        return $this->category;
    }
public function setName(string $name): void
{
    $this->name = $name;
}

public function setAmount(float $amount): void
{
    $this->amount = $amount;
}

public function setCategory(string $category): void
{
    $this->category = $category;
}
}
