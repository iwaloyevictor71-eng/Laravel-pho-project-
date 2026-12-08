

<?php

class Transaction
{
    public string $transactionId;
    public string $type;
    public float $amount;
    public string $date;

    public function __construct(
        string $transactionId,
        string $type,
        float $amount,
        string $date
    ) {
        $this->transactionId = $transactionId;
        $this->type = $type;
        $this->amount = $amount;
        $this->date = $date;
    }
}
