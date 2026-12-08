<?php

require_once __DIR__ . '/src/Models/Account.php';
require_once __DIR__ . '/src/Models/Customer.php';
require_once __DIR__ . '/src/Models/Transaction.php';
require_once __DIR__ . '/src/Bank.php';

// Create two accounts
$victor = new Account('ACC001', 'Victor', 80000);
$john = new Account('ACC002', 'John', 40000);

// Create the bank
$bank = new Bank();

// Add accounts
$bank->addAccount($victor);
$bank->addAccount($john);

// Transfer money
$bank->transfer($victor, $john, 20000);

// Display balances
echo "Victor's Balance: ₦" . $victor->getBalance() . "<br>";
echo "John's Balance: ₦" . $john->getBalance() . "<br>";

// Display transaction count
echo "Transactions: " . count($bank->getTransactions());

?>
