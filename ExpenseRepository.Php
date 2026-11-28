
<?php

namespace App\Repositories;

use App\Models\Expense;
use App\Database\Database;
use PDO;

class ExpenseRepository
{
    private PDO $connection;

    public function __construct(Database $database)
    {
        $this->connection = $database->connect();
    }

    public function save(Expense $expense): void
    {
        $sql = "INSERT INTO expenses (name, amount, category)
                VALUES (:name, :amount, :category)";

        $stmt = $this->connection->prepare($sql);

        $stmt->execute([
            'name' => $expense->getName(),
            'amount' => $expense->getAmount(),
            'category' => $expense->getCategory()
        ]);
    }

    public function getAll(): array
    {
        $stmt = $this->connection->query(
            "SELECT * FROM expenses"
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function delete(int $id): void
    {
        $stmt = $this->connection->prepare(
            "DELETE FROM expenses WHERE id = :id"
        );

        $stmt->execute([
            'id' => $id
        ]);
    }

    public function update(Expense $expense): void
    {
        $sql = "UPDATE expenses
                SET name = :name,
                    amount = :amount,
                    category = :category
                WHERE id = :id";

        $stmt = $this->connection->prepare($sql);

        $stmt->execute([
            'id' => $expense->getId(),
            'name' => $expense->getName(),
            'amount' => $expense->getAmount(),
            'category' => $expense->getCategory()
        ]);
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->connection->prepare(
            "SELECT * FROM expenses WHERE id = :id"
        );

        $stmt->execute([
            'id' => $id
        ]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result ?: null;
    }
}
