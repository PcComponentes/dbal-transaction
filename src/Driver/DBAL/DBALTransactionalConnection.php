<?php
declare(strict_types=1);

namespace PcComponentes\Transaction\Driver\DBAL;

use Doctrine\DBAL\Connection;
use PcComponentes\Transaction\Driver\TransactionalConnection;

final class DBALTransactionalConnection implements TransactionalConnection
{
    public function __construct(private Connection $DBALConnection, bool $nestTransactionsWithSavepoints = false)
    {
        // DBAL 2 and 3 need the setter to enable savepoints. DBAL 4 always uses them.
        if (false === $nestTransactionsWithSavepoints) {
            return;
        }

        @$this->DBALConnection->setNestTransactionsWithSavepoints(true);
    }

    public function beginTransaction(): void
    {
        $this->DBALConnection->beginTransaction();
    }

    public function commit(): void
    {
        $this->DBALConnection->commit();
    }

    public function rollBack(): void
    {
        $this->DBALConnection->rollBack();
    }

    public function isTransactionActive(): bool
    {
        return $this->DBALConnection->isTransactionActive();
    }
}
