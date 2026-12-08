<?php
class Bank
{
    private array $customers = [];
    private array $accounts = [];
    private array $transactions = [];

    public function addCustomer(Customer $customer): void
    {
        $this->customers[] = $customer;
    }

    public function addAccount(Account $account): void
    {
        $this->accounts[] = $account;
    }

    public function addTransaction(Transaction $transaction): void
    {
        $this->transactions[] = $transaction;
    }

    public function getCustomers(): array
    {
        return $this->customers;
    }

    public function getAccounts(): array
    {
        return $this->accounts;
    }

    public function getTransactions(): array
    {
        return $this->transactions;
    }
    public function transfer(
    Account $sender,
    Account $receiver,
    float $amount
): bool {
    if ($amount <= 0 || $sender->getBalance() < $amount) {
        return false;
    }

    if (!$sender->withdraw($amount)) {
        return false;
    }

    $receiver->deposit($amount);
  $this->addTransaction(new Transaction(
    uniqid('TRX'),
    'Transfer',
    $amount,
    date('Y-m-d H:i:s')
));      

    return true;
public function deposit(Account $account, float $amount): bool
{
    if ($amount <= 0) {
        return false;
    }

    $account->deposit($amount);

    $this->addTransaction(new Transaction(
        uniqid('TRX'),
        'Deposit',
        $amount,
        date('Y-m-d H:i:s')
    ));

    return true;
}        
public function withdraw(Account $account, float $amount): bool
{
    if ($amount <= 0) {
        return false;
    }

    if (!$account->withdraw($amount)) {
        return false;
    }

    $this->addTransaction(new Transaction(
        uniqid('TRX'),
        'Withdrawal',
        $amount,
        date('Y-m-d H:i:s')
    ));

    return true;
}        
}
}
