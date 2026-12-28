<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Shared;

use App\Application\Shared\TransactionManager;
use Doctrine\DBAL\Connection;

final readonly class DbalTransactionManager implements TransactionManager
{
    public function __construct(
        private Connection $connection,
    ) {}

    public function beginTransaction(): void
    {
        $this->connection->beginTransaction();
    }

    public function commit(): void
    {
        $this->connection->commit();
    }

    public function rollBack(): void
    {
        $this->connection->rollBack();
    }
}
