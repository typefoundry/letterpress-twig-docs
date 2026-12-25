<?php

declare(strict_types=1);

namespace App\Billing;

/**
 * Your service: a repository, a client of the billing API...
 */
interface BalanceProviderInterface
{
    /**
     * @return array{amount: float, currency: string, lowThreshold: float}
     */
    public function getBalance(int $userId): array;
}
