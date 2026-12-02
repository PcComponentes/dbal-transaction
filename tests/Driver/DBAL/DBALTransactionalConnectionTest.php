<?php
declare(strict_types=1);

namespace PcComponentes\Transaction\Tests\Driver\DBAL;

use Doctrine\DBAL\Connection;
use Doctrine\DBAL\DriverManager;
use PcComponentes\Transaction\Driver\DBAL\DBALTransactionalConnection;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class DBALTransactionalConnectionTest extends TestCase
{
    #[Test]
    public function given_dbal_connection_when_begin_transaction_then_it_is_done_in_dbal_connection(): void
    {
        $DBALConnection = $this->createMock(Connection::class);

        $DBALConnection
            ->expects($this->once())
            ->method('beginTransaction')
        ;

        $transactionalConnection = new DBALTransactionalConnection($DBALConnection);
        $transactionalConnection->beginTransaction();
    }

    #[Test]
    public function given_dbal_connection_when_commit_then_it_is_done_in_dbal_connection(): void
    {
        $DBALConnection = $this->createMock(Connection::class);

        $DBALConnection
            ->expects($this->once())
            ->method('commit')
        ;

        $transactionalConnection = new DBALTransactionalConnection($DBALConnection);
        $transactionalConnection->commit();
    }

    #[Test]
    public function given_dbal_connection_when_roll_back_then_it_is_done_in_dbal_connection(): void
    {
        $DBALConnection = $this->createMock(Connection::class);

        $DBALConnection
            ->expects($this->once())
            ->method('rollBack')
        ;

        $transactionalConnection = new DBALTransactionalConnection($DBALConnection);
        $transactionalConnection->rollBack();
    }

    #[Test]
    public function given_dbal_connection_when_is_in_transaction_active_then_return_true(): void
    {
        $DBALConnection = $this->createMock(Connection::class);

        $DBALConnection
            ->expects($this->once())
            ->method('isTransactionActive')
            ->willReturn(true)
        ;

        $transactionalConnection = new DBALTransactionalConnection($DBALConnection);
        $this->assertTrue($transactionalConnection->isTransactionActive());
    }

    #[Test]
    public function given_dbal_connection_when_is_not_in_transaction_active_then_return_false(): void
    {
        $DBALConnection = $this->createMock(Connection::class);

        $DBALConnection
            ->expects($this->once())
            ->method('isTransactionActive')
            ->willReturn(false)
        ;

        $transactionalConnection = new DBALTransactionalConnection($DBALConnection);
        $this->assertFalse($transactionalConnection->isTransactionActive());
    }

    #[Test]
    public function given_nested_transactions_with_savepoints_when_rolling_back_inner_then_outer_can_commit(): void
    {
        $connection = DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true]);
        $connection->executeStatement('CREATE TABLE entries (id INTEGER PRIMARY KEY)');
        $transactionalConnection = new DBALTransactionalConnection($connection, true);

        $transactionalConnection->beginTransaction();
        $connection->insert('entries', ['id' => 1]);
        $transactionalConnection->beginTransaction();
        $connection->insert('entries', ['id' => 2]);

        $transactionalConnection->rollBack();
        self::assertTrue($transactionalConnection->isTransactionActive());
        $transactionalConnection->commit();

        self::assertFalse($transactionalConnection->isTransactionActive());
        self::assertEquals([1], $connection->fetchFirstColumn('SELECT id FROM entries ORDER BY id'));
    }
}
