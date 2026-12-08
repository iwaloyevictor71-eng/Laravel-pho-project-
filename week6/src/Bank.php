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
}
