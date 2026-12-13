<?php

namespace Modules\Core\Tests\Concerns;

use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Proves the begin/commit/rollBack/rethrow contract of service methods that
 * wrap their work in a manual DB transaction.
 */
trait AssertsTransactionalFailure
{
    /**
     * A successful service call must leave the transaction level untouched
     * (i.e. it committed what it began).
     */
    protected function assertTransactionLevelUnchanged(int $levelBefore): void
    {
        $this->assertSame($levelBefore, DB::transactionLevel(), 'Service left a transaction open.');
    }

    /**
     * Force the given model event to fail, run the service call, and assert the
     * original exception is rethrown and the transaction was rolled back.
     *
     * @param class-string $modelClass
     * @param string       $event      a model event registration method: creating, updating, deleting …
     */
    protected function assertFailureRollsBackAndRethrows(string $modelClass, string $event, callable $act): void
    {
        $levelBefore = DB::transactionLevel();
        $modelClass::{$event}(static function (): void {
            throw new RuntimeException('forced failure');
        });

        $thrown = null;

        try {
            $act();
        } catch (RuntimeException $e) {
            $thrown = $e;
        }

        $this->assertNotNull($thrown, 'The service swallowed the exception instead of rethrowing it.');
        $this->assertSame('forced failure', $thrown->getMessage());
        $this->assertTransactionLevelUnchanged($levelBefore);
    }
}
