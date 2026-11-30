<?php

require_once __DIR__ . '/src/Models/Expense.php';
require_once __DIR__ . '/src/Models/Category.php';
require_once __DIR__ . '/src/Models/User.php';
require_once __DIR__ . '/src/Database/Database.php';
require_once __DIR__ . '/src/Repositories/ExpenseRepository.php';
require_once __DIR__ . '/src/Models/Admin.php';
require_once __DIR__ . '/src/Models/Payment.php';
require_once __DIR__ . '/src/Models/CashPayment.php';
require_once __DIR__ . '/src/Models/CardPayment.php';

use App\Models\Admin;
use App\Models\CashPayment;
use App\Models\CardPayment;
use App\Models\Expense;
use App\Models\Category;
use App\Models\User;
use App\Database\Database;
use App\Repositories\ExpenseRepository;

echo "Currency: " . Expense::CURRENCY . "<br>";

$admin = new Admin(
    1,
    "Victor",
    "admin@example.com"
);

$user = new User(
    2,
    "John",
    "john@example.com"
);

echo $user->getRole() . "<br>";
echo $admin->getRole() . "<br>";

echo $admin->manageUsers() . "<br>";

$database = new Database();
echo Expense::formatAmount(15000) . "<br>";

$database->createTables();

$repository = new ExpenseRepository($database);

$expense = new Expense(
    null,
    "Rice",
    15000,
    "Food"
);

$repository->save($expense);

$expenses = $repository->getAll();

foreach ($expenses as $item) {
    echo "Name: " . $item['name'] . "<br>";
    echo "Amount: N" . $item['amount'] . "<br>";
    echo "Category: " . $item['category'] . "<br><br>";
}

$expense = $repository->findById(1);

if ($expense) {
    echo "Found Expense: " . $expense['name'];
} else {
    echo "Expense not found.";
}

$updatedExpense = new Expense(
    1,
    "Rice",
    16000,
    "Food"
);

$repository->update($updatedExpense);
echo "<br>Expense updated successfully!";

$repository->delete(1);
echo "<br>Expense deleted successfully!";

$payment = new CashPayment();
echo "<br>" . $payment->pay(15000);

$card = new CardPayment();
echo "<br>" . $card->pay(25000);
