
<?php

class Customer
{
    public string $customerId;
    public string $name;
    public string $email;

    public function __construct(
        string $customerId,
        string $name,
        string $email
    ) {
        $this->customerId = $customerId;
        $this->name = $name;
        $this->email = $email;
    }
}

